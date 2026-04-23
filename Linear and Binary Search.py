import streamlit as st
import time
import math

st.title("Algoritma Pencarian")

# Fungsi Linear Search dengan Progress Bar
def linear_search(arr, target, progress_bar, progress_text):
    for i in range(len(arr)):
        # Update UI setiap 10.000 iterasi agar Streamlit tidak freeze
        if i % 10000 == 0 or i == len(arr) - 1:
            progress_value = int((i + 1) / len(arr) * 100)
            progress_bar.progress(progress_value)
            progress_text.text(f"Progress: {progress_value}%")
            
        if arr[i] == target:
            # Jika ketemu, pastikan progress langsung 100%
            progress_bar.progress(100)
            progress_text.text("Progress: 100%")
            return i
            
    return -1

# Fungsi Binary Search dengan Progress Bar
def binary_search(arr, target, progress_bar, progress_text):
    low = 0
    high = len(arr) - 1
    langkah = 0
    
    # Maksimal langkah log2(N) untuk kalkulasi persentase progress
    max_langkah = int(math.log2(len(arr))) + 1

    while low <= high:
        langkah += 1
        # Kalkulasi progress berdasarkan jumlah pembagian
        progress_value = min(int((langkah / max_langkah) * 100), 100)
        progress_bar.progress(progress_value)
        progress_text.text(f"Progress: {progress_value}%")
        
        # Tambahan jeda sangat kecil agar animasi progress terlihat di UI
        # Karena binary search terlalu cepat untuk array 1 juta elemen
        time.sleep(0.05) 

        mid = (low + high) // 2
        if arr[mid] == target:
            progress_bar.progress(100)
            progress_text.text("Progress: 100%")
            return mid
        elif arr[mid] < target:
            low = mid + 1
        else:
            high = mid - 1
            
    return -1

# --- Tampilan UI (User Interface) ---

# Membuat list berisi 1 juta elemen (0 hingga 999.999)
arr = list(range(0, 1000000))

target = st.number_input("Masukkan angka yang ingin dicari (0 - 999.999)", min_value=0, max_value=999999, value=999999)
alg = st.radio("Pilih algoritma", ["Linear Search", "Binary Search"])

if st.button("Cari"):
    # Inisialisasi komponen UI
    progress_bar = st.progress(0)
    progress_text = st.empty()
    
    st.write("Mulai mencari...")
    start_time = time.time()
    
    # Menjalankan algoritma sesuai pilihan user
    if alg == "Linear Search":
        index = linear_search(arr, target, progress_bar, progress_text)
        waktu_kompleksitas = "O(n)"
    else:
        index = binary_search(arr, target, progress_bar, progress_text)
        waktu_kompleksitas = "O(log n)"
        
    end_time = time.time()
    durasi = end_time - start_time

    # Menampilkan Hasil
    st.markdown("---")
    if index != -1:
        st.success(f"Berhasil! Angka **{target}** ditemukan pada indeks ke-**{index}**.")
    else:
        st.error(f"Gagal! Angka **{target}** tidak ditemukan dalam array.")
        
    # Menampilkan Statistik
    col1, col2 = st.columns(2)
    with col1:
        st.info(f"⏱️ Waktu Eksekusi:\n\n**{durasi:.5f} detik**")
    with col2:
        st.info(f"📊 Kompleksitas Waktu:\n\n**{waktu_kompleksitas}**")