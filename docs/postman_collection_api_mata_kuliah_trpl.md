{
  "info": {
    "name": "API Mata Kuliah TRPL - Kelompok 3 (PLMKB502)",
    "description": "Koleksi pengujian endpoint REST API Mata Kuliah Prodi TRPL Politeknik Negeri Medan (GET Publik, POST & DELETE dengan Bearer Token).",
    "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
  },
  "item": [
    {
      "name": "1. GET Semua Mata Kuliah (Publik)",
      "request": {
        "method": "GET",
        "header": [
          {
            "key": "Accept",
            "value": "application/json"
          }
        ],
        "url": {
          "raw": "http://siakad-matkul.rf.gd/api/matkul",
          "protocol": "http",
          "host": ["siakad-matkul", "rf", "gd"],
          "path": ["api", "matkul"]
        }
      }
    },
    {
      "name": "2. GET Mata Kuliah per Semester (Semester 3)",
      "request": {
        "method": "GET",
        "header": [
          {
            "key": "Accept",
            "value": "application/json"
          }
        ],
        "url": {
          "raw": "http://siakad-matkul.rf.gd/api/matkul/semester/3",
          "protocol": "http",
          "host": ["siakad-matkul", "rf", "gd"],
          "path": ["api", "matkul", "semester", "3"]
        }
      }
    },
    {
      "name": "3. POST Tambah Mata Kuliah (Token Valid)",
      "request": {
        "method": "POST",
        "header": [
          {
            "key": "Authorization",
            "value": "Bearer SIAKAD-TRPL-2026"
          },
          {
            "key": "Content-Type",
            "value": "application/json"
          }
        ],
        "body": {
          "mode": "raw",
          "raw": "{\n  \"kode_matkul\": \"TRPL709\",\n  \"nama_matkul\": \"Cloud Computing\",\n  \"sks\": 3,\n  \"semester\": 5,\n  \"tahun_akademik\": \"2026/2027\"\n}"
        },
        "url": {
          "raw": "http://siakad-matkul.rf.gd/api/matkul",
          "protocol": "http",
          "host": ["siakad-matkul", "rf", "gd"],
          "path": ["api", "matkul"]
        }
      }
    },
    {
      "name": "4. POST Uji Keamanan (Token Salah -> 401)",
      "request": {
        "method": "POST",
        "header": [
          {
            "key": "Authorization",
            "value": "Bearer TOKEN-SALAH"
          },
          {
            "key": "Content-Type",
            "value": "application/json"
          }
        ],
        "body": {
          "mode": "raw",
          "raw": "{\n  \"kode_matkul\": \"TRPL999\",\n  \"nama_matkul\": \"Uji Ilegal\",\n  \"sks\": 2,\n  \"semester\": 1,\n  \"tahun_akademik\": \"2026/2027\"\n}"
        },
        "url": {
          "raw": "http://siakad-matkul.rf.gd/api/matkul",
          "protocol": "http",
          "host": ["siakad-matkul", "rf", "gd"],
          "path": ["api", "matkul"]
        }
      }
    },
    {
      "name": "5. DELETE Hapus Mata Kuliah Uji Coba (TRPL709)",
      "request": {
        "method": "DELETE",
        "header": [
          {
            "key": "Authorization",
            "value": "Bearer SIAKAD-TRPL-2026"
          }
        ],
        "url": {
          "raw": "http://siakad-matkul.rf.gd/api/matkul/TRPL709",
          "protocol": "http",
          "host": ["siakad-matkul", "rf", "gd"],
          "path": ["api", "matkul", "TRPL709"]
        }
      }
    }
  ]
}