# Membuat list
buah = ["Apel", "Jeruk", "Mangga", "Pisang"]

# Mengakses elemen list
print(buah[0]) # Apel

# Menambahkan elemen
buah.append("Anggur")

# Menghapus elemen
buah.remove("Jeruk")

# Menampilkan list setelah perubahan
print(buah) # ['Apel', 'Mangga', 'Pisang', 'Anggur']

data = [1, 2, 3]
data.append(4)
data.remove(2)
print(data)

from array import *
arr = array('i',[10,20,30,40,50])

if __name__=='__main__':
    arr.remove(40) # Hapus di indeks array ke 3
    for i in arr:
        print(i)
    arr[2] = 75 # Update nilai array di lokasi ke 2
    for i in arr:
        print(i)