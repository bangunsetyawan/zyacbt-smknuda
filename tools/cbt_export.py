#!/usr/bin/env python3
"""
Read-only CLI helper untuk menarik dokumen laporan ZYA CBT (smknuda2)
lewat jalur belakang (MariaDB read-only + HTTP localhost ke zyacbt-web).

Mendukung:
  1. list  : Daftar tes, status berjalan/selesai, nama guru & Google Drive Folder ID
  2. pull  : Tarik Hasil Tes PG (.xlsx), Evaluasi Esai (.html siap render PDF),
             Analisis Butir Soal PG (.xlsx 2-sheet & .html siap render PDF)
             dan hasilkan manifest.json siap upload ke Google Drive per guru.

ATURAN: 100% READ-ONLY terhadap database ujian.
"""

import argparse
import http.cookiejar
import json
import os
import re
import subprocess
import sys
import urllib.parse
import urllib.request
from datetime import datetime

BASE_URL = os.environ.get("CBT_BASE_URL", "http://127.0.0.1")
DB_CONTAINER = os.environ.get("CBT_DB_CONTAINER", "zyacbt-db")

DRIVE_ROOT_ASAS_ID = "1ozdQ2TtjFXHYS84W1EQM65d7uDSbzRAj"
DRIVE_HASIL_ROOT_ID = "1Ax0a-23DUDLf-Ok4v6zS5U9Lq7-xITBp"

DRIVE_FOLDER_MAP = {
    "Bangun Setyawan, S.T.": "1r-eXnI73fNSI28gTe_nUrp_koiHyIOwc",
    "Cucu Eva Wulandari, S.E.": "10WalHZ06yIDXOjCkXPsHZodhKBvcYecC",
    "Delta Dwi Ayu Safitri, S.Pd.": "198h9jR7evegvVhBIGlFzesEMCFI8mDQp",
    "Fatkuroji": "1iy-NAcuf5gUA6E2VnMYk6Tq965OJzM31",
    "Iin Nur Inayah, S.Pd.": "1i8xgeHwmCek5qwyO_e_sQgqVuRFHuIih",
    "Imam Syafi'i, S.Tr.Kom.": "1Rg74sIE_LovQhZIujmOhG8vKbZpb4W8k",
    "Jabar Gayeng T., S.T.": "1Glg0yS4IN83QGZ5A0acv8yNX-RMSKXV0",
    "M. Abdul Muiz": "13b5yFuX96l3Jq6KoNpMBbymcGmAU2eVz",
    "Moch. Syaefuddin Subakti, S.P.": "1tVVVzyxIlQ0ex0Dgg6m764OaC91yvutJ",
    "Mohammad Agustian, S.Kom.": "19OnJHd_1ozmU_OAyqzKZWhW-0FiHB6M1",
    "Mokhammad Nuryanto": "1Gh0AZlrgIU1gznsy0Y9AAnB_cVdjM0-J",
    "Muhammad Ilmi, M.Pd.": "1ACJWx7zV_tJ3rsxDuPnHX2IUo3Kr_v6Z",
    "Nuri Tika Sari, S.Pd.": "1jyQQtSdxCUKuZ6yu2R6deY_KVKMXn2Yv",
    "Nurul Khotimah, S.Pd.": "13HbNkm-S4I2KC82ZWkhtfcc7b2OTZK9l",
    "Susanti, S.Pd.": "1bPneiRbf8GslPGawJMR8F3jvfK1DnUq5",
    "Tommi Sanjaya Putra, S.Pd.": "1u9TDp0qac40lOoKpPzjjqXbuhJ6bnMUm",
    "Yeni Ernawati, S.Pd.": "1VQgp0QlJ1m0Ij1uhX50DsQZjnfkW9kQl",
    "Yulia Dwi Puspita Sari": "1jWsy0sU3j18Ud339NXph6LT_vTsVT3WT",
}

GRUP_MAP = {
    "2": "X AK",
    "3": "X TKJ",
    "4": "X TKR",
    "5": "XI AK",
    "6": "XI TKJ",
    "7": "XI TKR",
    "8": "XII AK",
    "9": "XII TKJ",
    "10": "XII TKR",
}


def run_sql(sql: str):
    """Jalankan query SELECT read-only di zyacbt-db dan kembalikan list of dicts."""
    cmd = [
        "docker", "exec", "-i", DB_CONTAINER,
        "sh", "-c",
        'mysql --batch --raw -u"$MARIADB_USER" -p"$MARIADB_PASSWORD" "$MARIADB_DATABASE"',
    ]
    proc = subprocess.run(cmd, input=sql, text=True, capture_output=True)
    if proc.returncode != 0:
        raise RuntimeError(f"SQL error: {proc.stderr.strip()}")
    lines = [ln for ln in proc.stdout.splitlines() if ln.strip() != ""]
    if not lines:
        return []
    headers = lines[0].split("\t")
    rows = []
    for ln in lines[1:]:
        vals = ln.split("\t")
        while len(vals) < len(headers):
            vals.append("")
        rows.append(dict(zip(headers, vals)))
    return rows


def sanitize_filename(name: str) -> str:
    s = re.sub(r'[\\/:*?"<>|]+', "-", str(name))
    s = re.sub(r"\s+", " ", s).strip()
    return s


def resolve_grup(grup_arg: str):
    if not grup_arg or grup_arg.lower() == "semua":
        return "semua", "Semua Kelas"
    if grup_arg in GRUP_MAP:
        return grup_arg, GRUP_MAP[grup_arg]
    norm = grup_arg.strip().upper()
    for gid, gname in GRUP_MAP.items():
        if gname.upper() == norm:
            return gid, gname
    raise ValueError(f"Grup tidak dikenali: {grup_arg}. Gunakan 'semua' atau ID 2..10 / nama kelas (mis. 'X TKJ').")


def query_tests(hari=None, guru=None, cari=None, jenis="semua", aktif_saja=True, tes_ids=None):
    sql = """
    SELECT
        t.tes_id,
        t.tes_nama,
        DATE(t.tes_begin_time) AS tgl,
        t.tes_begin_time,
        COALESCE(MIN(TRIM(REPLACE(COALESCE(tp.topik_detail, ''), 'Guru Mapel : ', ''))), '') AS guru,
        COUNT(DISTINCT tu.tesuser_id) AS jml_peserta,
        SUM(CASE WHEN tu.tesuser_status = 1
                  AND DATE_ADD(tu.tesuser_creation_time, INTERVAL t.tes_duration_time MINUTE) >= NOW()
                 THEN 1 ELSE 0 END) AS berjalan,
        SUM(CASE WHEN tu.tesuser_id IS NOT NULL
                  AND (tu.tesuser_status = 4
                       OR DATE_ADD(tu.tesuser_creation_time, INTERVAL t.tes_duration_time MINUTE) < NOW())
                 THEN 1 ELSE 0 END) AS selesai,
        GROUP_CONCAT(DISTINCT CONCAT(g.grup_id, ':', g.grup_nama) ORDER BY g.grup_nama SEPARATOR ',') AS kelas_peserta,
        CASE
            WHEN t.tes_nama LIKE '%(PG)%' THEN 'pg'
            WHEN t.tes_nama LIKE '%(Esai)%' THEN 'esai'
            ELSE 'lain'
        END AS jenis
    FROM cbt_tes t
    LEFT JOIN cbt_tes_topik_set tts ON tts.tset_tes_id = t.tes_id
    LEFT JOIN cbt_topik tp ON tp.topik_id = tts.tset_topik_id
    LEFT JOIN cbt_tes_user tu ON tu.tesuser_tes_id = t.tes_id
    LEFT JOIN cbt_user u ON u.user_id = tu.tesuser_user_id
    LEFT JOIN cbt_user_grup g ON g.grup_id = u.user_grup_id
    GROUP BY t.tes_id, t.tes_nama, t.tes_begin_time
    ORDER BY t.tes_begin_time DESC, t.tes_nama ASC;
    """
    rows = run_sql(sql)
    out = []
    id_set = set(str(x).strip() for x in tes_ids) if tes_ids else None
    for r in rows:
        jml = int(r["jml_peserta"] or 0)
        if id_set is not None and r["tes_id"] not in id_set:
            continue
        if id_set is None and aktif_saja and jml <= 0:
            continue
        if hari and r["tgl"] != hari:
            continue
        if guru and guru.lower() not in r["guru"].lower():
            continue
        if cari and cari.lower() not in r["tes_nama"].lower():
            continue
        if jenis != "semua" and r["jenis"] != jenis:
            continue

        kelas_list = []
        if r["kelas_peserta"] and r["kelas_peserta"] != "NULL":
            for pair in r["kelas_peserta"].split(","):
                if ":" in pair:
                    gid, gname = pair.split(":", 1)
                    kelas_list.append({"grup_id": gid, "grup_nama": gname})

        guru_name = r["guru"]
        out.append({
            "tes_id": int(r["tes_id"]),
            "tes_nama": r["tes_nama"],
            "tgl": r["tgl"],
            "jenis": r["jenis"],
            "guru": guru_name,
            "drive_folder_id": DRIVE_FOLDER_MAP.get(guru_name, DRIVE_HASIL_ROOT_ID),
            "jml_peserta": jml,
            "berjalan": int(r["berjalan"] or 0),
            "selesai": int(r["selesai"] or 0),
            "kelas_peserta": kelas_list,
        })
    return out


class CbtClient:
    def __init__(self, base_url: str, username: str, password: str):
        self.base_url = base_url.rstrip("/")
        self.cj = http.cookiejar.CookieJar()
        self.opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(self.cj))
        self._login(username, password)

    def _login(self, username: str, password: str):
        url = f"{self.base_url}/index.php/manager/welcome/login"
        data = urllib.parse.urlencode({"username": username, "password": password}).encode("utf-8")
        req = urllib.request.Request(url, data=data, method="POST")
        with self.opener.open(req, timeout=30) as resp:
            body = resp.read().decode("utf-8", errors="replace")
        try:
            j = json.loads(body)
        except Exception as exc:
            raise RuntimeError(f"Login CBT gagal (bukan JSON): {body[:200]}") from exc
        if str(j.get("status")) != "1":
            raise RuntimeError(f"Login CBT ditolak: {j.get('error', body)}")

    def fetch(self, path: str, post_data=None) -> bytes:
        url = f"{self.base_url}{path}"
        if post_data is not None:
            data = urllib.parse.urlencode(post_data).encode("utf-8")
            req = urllib.request.Request(url, data=data, method="POST")
        else:
            req = urllib.request.Request(url, method="GET")
        with self.opener.open(req, timeout=120) as resp:
            return resp.read()


def save_and_validate(content: bytes, filepath: str, kind: str):
    if kind == "xlsx":
        if not content.startswith(b"PK\x03\x04"):
            preview = content[:250].decode("utf-8", errors="replace")
            raise RuntimeError(f"Output bukan file XLSX valid untuk {filepath}: {preview}")
    elif kind == "html":
        head = content[:400].decode("utf-8", errors="replace").lower()
        if "<!doctype html" not in head and "<html" not in head:
            raise RuntimeError(f"Output bukan HTML cetak valid untuk {filepath}: {head[:200]}")
        if "manager/welcome/login" in head:
            raise RuntimeError(f"Session login kedaluwarsa saat mengambil {filepath}")
    os.makedirs(os.path.dirname(filepath), exist_ok=True)
    with open(filepath, "wb") as f:
        f.write(content)
    return len(content)


def cmd_list(args):
    items = query_tests(
        hari=args.hari,
        guru=args.guru,
        cari=args.cari,
        jenis=args.jenis,
        aktif_saja=not args.semua_jadwal,
    )
    if args.json:
        print(json.dumps({
            "total": len(items),
            "drive_hasil_root_id": DRIVE_HASIL_ROOT_ID,
            "tests": items,
        }, ensure_ascii=False, indent=2))
        return

    print(f"{'ID':<5} {'TGL':<10} {'JNS':<4} {'PST':>3} {'JLN':>3} {'SLS':>3}  {'GURU':<30} {'NAMA TES'}")
    print("-" * 115)
    for it in items:
        print(
            f"{it['tes_id']:<5} {it['tgl']:<10} {it['jenis'].upper():<4} "
            f"{it['jml_peserta']:>3} {it['berjalan']:>3} {it['selesai']:>3}  "
            f"{it['guru'][:30]:<30} {it['tes_nama']}"
        )
    print(f"\nTotal: {len(items)} tes")


def cmd_pull(args):
    user = args.user or os.environ.get("CBT_USER", "")
    pwd = args.password or os.environ.get("CBT_PASS", "")
    if not user or not pwd:
        print("ERROR: Berikan kredensial manager via --user/--pass atau env CBT_USER/CBT_PASS.", file=sys.stderr)
        sys.exit(2)

    tes_ids = [x.strip() for x in args.tes_id.split(",") if x.strip()] if args.tes_id else None
    tests = query_tests(
        hari=args.hari,
        guru=args.guru,
        cari=args.cari,
        jenis=args.jenis,
        aktif_saja=True,
        tes_ids=tes_ids,
    )
    if not tests:
        print(json.dumps({"status": "empty", "message": "Tidak ada tes yang cocok.", "files": []}, ensure_ascii=False))
        return

    grup_id, grup_label = resolve_grup(args.grup)
    client = CbtClient(BASE_URL, user, pwd)

    run_dir = os.path.abspath(args.out)
    os.makedirs(run_dir, exist_ok=True)

    manifest_files = []
    errors = []

    for t in tests:
        tid = t["tes_id"]
        tnama = t["tes_nama"]
        safe_tes = sanitize_filename(tnama)
        guru = t["guru"]
        folder_id = t["drive_folder_id"]
        guru_dir = os.path.join(run_dir, sanitize_filename(guru or "Tanpa_Guru"))

        # Rentang waktu satu bulan penuh berdasarkan bulan ujian agar mencakup susulan
        ym = t["tgl"][:7] if len(t["tgl"]) >= 7 else datetime.now().strftime("%Y-%m")
        waktu_seg = f"{ym}-01%2000:00%20-%20{ym}-31%2023:59"

        # Tentukan target kelas
        if args.per_kelas and t["kelas_peserta"]:
            targets = [(k["grup_id"], k["grup_nama"]) for k in t["kelas_peserta"]]
        else:
            if grup_id == "semua" and len(t["kelas_peserta"]) == 1:
                only = t["kelas_peserta"][0]
                targets = [(only["grup_id"], only["grup_nama"])]
            else:
                targets = [(grup_id, grup_label)]

        # Paket dokumen
        paket = args.paket
        if paket == "auto":
            want = ["hasil_pg", "analisis_xlsx", "analisis_html"] if t["jenis"] == "pg" else ["esai"]
        elif paket == "analisis":
            want = ["analisis_xlsx", "analisis_html"]
        else:
            want = [p.strip() for p in paket.split(",") if p.strip()]

        for gid, glabel in targets:
            safe_g = sanitize_filename(glabel)

            if "hasil_pg" in want:
                try:
                    path = f"/index.php/manager/tes_hasil/export/{tid}/{gid}/{waktu_seg}/{args.urutkan}/{args.status_hasil}"
                    raw = client.fetch(path)
                    fname = f"Hasil_PG - {safe_tes} - {safe_g}.xlsx"
                    fpath = os.path.join(guru_dir, fname)
                    size = save_and_validate(raw, fpath, "xlsx")
                    manifest_files.append({
                        "tes_id": tid,
                        "tes_nama": tnama,
                        "kelas": glabel,
                        "guru": guru,
                        "drive_folder_id": folder_id,
                        "jenis_dokumen": "hasil_pg_xlsx",
                        "local_path": fpath,
                        "needs_pdf_render": False,
                        "suggested_upload_name": fname,
                        "bytes": size,
                    })
                except Exception as exc:
                    errors.append({"tes_id": tid, "kelas": glabel, "jenis": "hasil_pg", "error": str(exc)})

            if "esai" in want and t["jenis"] == "esai":
                try:
                    qs = urllib.parse.urlencode({
                        "tes": tid,
                        "grup": gid,
                        "status_koreksi": args.status_koreksi,
                        "soal_id": "semua",
                    })
                    raw = client.fetch(f"/index.php/manager/tes_evaluasi/cetak?{qs}")
                    base_name = f"Jawaban_Esai - {safe_tes} - {safe_g}"
                    fpath = os.path.join(guru_dir, base_name + ".html")
                    size = save_and_validate(raw, fpath, "html")
                    manifest_files.append({
                        "tes_id": tid,
                        "tes_nama": tnama,
                        "kelas": glabel,
                        "guru": guru,
                        "drive_folder_id": folder_id,
                        "jenis_dokumen": "evaluasi_esai_pdf",
                        "local_path": fpath,
                        "needs_pdf_render": True,
                        "pdf_orientation": "portrait",
                        "suggested_upload_name": base_name + ".pdf",
                        "bytes": size,
                    })
                except Exception as exc:
                    errors.append({"tes_id": tid, "kelas": glabel, "jenis": "esai", "error": str(exc)})

            if "analisis_xlsx" in want and t["jenis"] == "pg":
                try:
                    raw = client.fetch(
                        "/index.php/manager/laporan_analisis_butir_soal/export",
                        post_data={"pilih-tes": str(tid), "pilih-grup": str(gid)},
                    )
                    fname = f"Analisis_Butir - {safe_tes} - {safe_g}.xlsx"
                    fpath = os.path.join(guru_dir, fname)
                    size = save_and_validate(raw, fpath, "xlsx")
                    manifest_files.append({
                        "tes_id": tid,
                        "tes_nama": tnama,
                        "kelas": glabel,
                        "guru": guru,
                        "drive_folder_id": folder_id,
                        "jenis_dokumen": "analisis_butir_xlsx",
                        "local_path": fpath,
                        "needs_pdf_render": False,
                        "suggested_upload_name": fname,
                        "bytes": size,
                    })
                except Exception as exc:
                    errors.append({"tes_id": tid, "kelas": glabel, "jenis": "analisis_xlsx", "error": str(exc)})

            if "analisis_html" in want and t["jenis"] == "pg":
                try:
                    qs = urllib.parse.urlencode({
                        "tes_id": tid,
                        "grup_id": gid,
                        "mode": args.mode,
                    })
                    raw = client.fetch(f"/index.php/manager/laporan_analisis_butir_soal/cetak?{qs}")
                    base_name = f"Analisis_Butir - {safe_tes} - {safe_g} ({args.mode})"
                    fpath = os.path.join(guru_dir, base_name + ".html")
                    size = save_and_validate(raw, fpath, "html")
                    manifest_files.append({
                        "tes_id": tid,
                        "tes_nama": tnama,
                        "kelas": glabel,
                        "guru": guru,
                        "drive_folder_id": folder_id,
                        "jenis_dokumen": "analisis_butir_pdf",
                        "local_path": fpath,
                        "needs_pdf_render": True,
                        "pdf_orientation": "portrait" if args.mode == "ringkasan" else "landscape",
                        "suggested_upload_name": base_name + ".pdf",
                        "bytes": size,
                    })
                except Exception as exc:
                    errors.append({"tes_id": tid, "kelas": glabel, "jenis": "analisis_html", "error": str(exc)})

    manifest = {
        "status": "ok" if not errors else "partial",
        "generated_at": datetime.now().isoformat(timespec="seconds"),
        "out_dir": run_dir,
        "drive_hasil_root_id": DRIVE_HASIL_ROOT_ID,
        "total_files": len(manifest_files),
        "files": manifest_files,
        "errors": errors,
    }
    manifest_path = os.path.join(run_dir, "manifest.json")
    with open(manifest_path, "w", encoding="utf-8") as mf:
        json.dump(manifest, mf, ensure_ascii=False, indent=2)

    print(json.dumps(manifest, ensure_ascii=False, indent=2))


def main():
    p = argparse.ArgumentParser(description="ZYA CBT Read-Only Export Helper (smknuda2)")
    sub = p.add_subparsers(dest="cmd", required=True)

    pl = sub.add_parser("list", help="Daftar tes & status peserta + mapping folder Drive guru")
    pl.add_argument("--hari", help="Filter tanggal YYYY-MM-DD (mis. 2026-12-04)")
    pl.add_argument("--guru", help="Filter sebagian nama guru (mis. Bangun)")
    pl.add_argument("--cari", help="Filter sebagian nama tes (mis. Sejarah)")
    pl.add_argument("--jenis", choices=["semua", "pg", "esai"], default="semua")
    pl.add_argument("--semua-jadwal", action="store_true", help="Sertakan jadwal yang belum ada peserta")
    pl.add_argument("--json", action="store_true", help="Output dalam format JSON")
    pl.set_defaults(func=cmd_list)

    pp = sub.add_parser("pull", help="Tarik file Excel/HTML siap PDF & buat manifest.json")
    pp.add_argument("--tes-id", help="Satu atau beberapa tes_id dipisah koma (mis. 1026,1027)")
    pp.add_argument("--hari", help="Filter tanggal YYYY-MM-DD")
    pp.add_argument("--guru", help="Filter nama guru (mis. Bangun)")
    pp.add_argument("--cari", help="Filter nama tes/mapel (mis. Sejarah)")
    pp.add_argument("--jenis", choices=["semua", "pg", "esai"], default="semua")
    pp.add_argument("--grup", default="semua", help="semua, ID grup (2..10), atau nama kelas (mis. 'X TKJ')")
    pp.add_argument("--per-kelas", action="store_true", help="Pecah tarikan otomatis per masing-masing kelas peserta")
    pp.add_argument(
        "--paket",
        default="auto",
        help="auto | hasil_pg | esai | analisis | analisis_xlsx | analisis_html (bisa dipisah koma)",
    )
    pp.add_argument("--mode", choices=["lengkap", "ringkasan", "matriks"], default="lengkap", help="Mode cetak PDF Analisis Butir")
    pp.add_argument("--status-koreksi", choices=["semua", "belum", "sudah"], default="semua", help="Filter status koreksi Esai")
    pp.add_argument("--status-hasil", choices=["mengerjakan", "tidak"], default="mengerjakan", help="Filter status Hasil PG")
    pp.add_argument("--urutkan", choices=["nama", "tertinggi", "terendah", "waktu", "tes"], default="nama")
    pp.add_argument("--out", default="/tmp/cbt_export", help="Direktori output lokal di smknuda2")
    pp.add_argument("--user", help="Username manager CBT (default env CBT_USER)")
    pp.add_argument("--pass", dest="password", help="Password manager CBT (default env CBT_PASS)")
    pp.set_defaults(func=cmd_pull)

    args = p.parse_args()
    args.func(args)


if __name__ == "__main__":
    main()
