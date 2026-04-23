import time

# Fungsi untuk mencari elemen dalam daftar
def cari_elemen(arr, target):
    for item in arr:
        if item == target:
            return True
        return False
    
# Ukuran daftar yang berbeda
list_sizes = [100000000]

# Melakukan pencarian pada daftar berukuran berbeda
for size in list_sizes:
    test_list = list(range(size))
    target = size + 1 # Elemen yang tidak ada di daftar
    
    start_time = time.time()
    found = cari_elemen(test_list, target)
    end_time = time.time()
    elapsed_time = end_time - start_time
    
    print(f"Ukuran Daftar: {size}, Ditemukan: {found}, Waktu Eksekusi: {elapsed_time:.6f} detik")