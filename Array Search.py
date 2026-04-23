import FreeSimpleGUI as tampilan
import time

def linear_search(arr, target):
    for i in range(len(arr)):
        if arr[i] == target:
            return i
        return -1
    
def main():
    tampilan.theme('DarkBrown2')
    Layout = [
        [tampilan.Text('Masukkan daftar angka (pisahkan dengan koma):')],
        [tampilan.InputText(key='-ARRAY-', size=(71))],
        [tampilan.Text('Masukkan angka yang dicari:')],
        [tampilan.InputText(key='-TARGET-', size=(71))],
        [tampilan.Button('Cari', key='Cari'),
        tampilan.Button('Ulang', key='Ulang'),
        tampilan.Button('Keluar', key='Keluar')],
    ]
    
    window = tampilan.Window('Pencarian Linier', Layout)
    
    while True:
        event, values = window.read()
        if event == tampilan.WIN_CLOSED:
            break
        
        if event == 'Keluar':
            tanya = tampilan.popup_yes_no('Anda yakin ingin keluar (Yes/No) ?')
            if tanya == 'Yes':
                break
            
        if event == 'Ulang':
            window['-ARRAY-'].update('')
            window['-TARGET-'].update('')
            
        if event == 'Cari':
            try:
                arr = list(map(int, values['-ARRAY-'].split(',')))
                target = int(values['-TARGET-'])
                start_time = time.time()
                index = linear_search(arr, target)
                elapsed_time = time.time() - start_time
                
                if index != -1:
                    tampilan.popup(f'Angka ditemukan di indeks {index} (waktu: {elapsed_time:.6f} detik)')
                else:
                    tampilan.popup(f'Angka tidak ditemukan (waktu: {elapsed_time:.6f} detik)')
            except ValueError:
                tampilan.popup_error('Maaf...data yang dimasukkan salah...!!!')
                
    window.close()
    
if __name__ == '__main__':
    main()