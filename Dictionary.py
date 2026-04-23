# Dictionary
data = {'nama': 'Asep', 'umur': 25}
print(data['nama'])
kumpulan = set([1, 2, 2, 3])
print(kumpulan)

# Membuat Dictionary
siswa = {"nama": "Ali", "usia": 20, "jurusan": "informatika"}

# Mengakses nilai berdasarkan key
print(siswa["nama"]) #Ali

# Menambahkan pasangan key-value
siswa["email"] = "ali@example.com"

# Menghapus key-value
del siswa["usia"]

# Menampilkan dictionary setelah perubahan
print(siswa) # {"nama": "Ali", "usia": 20, "jurusan": "informatika"}

# Membuat set
angka_unik = {1, 2, 3, 4, 5, 2, 3}

# Set hanya menyimpan nilai unik
print(angka_unik) # {1, 2, 3, 4, 5}

# Menambahkan elemen
angka_unik.add(6)

# Menghapus elemen
angka_unik.remove(3)

print(angka_unik) # {1, 2, 4, 5, 6}