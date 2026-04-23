def cari_maksimum(data):
    maksimum = data[0]
    for nilai in data:
        if nilai > maksimum:
            maksimum = nilai
        return maksimum
    
print(cari_maksimum([3, 5, 2, 8, 6]))

def tambah(a, b):
    return a + b
print(tambah(3, 4))