def faktorial(n):
    if n == 0:
        return 1
    return n * faktorial(n-1)

def hitung_FPB(x,y):
    print('', x, '/',y,':',x // y, 'sisa', x % y)
    while(y):
        x, y = y, x % y
        if y != 0:
            print('', x, '/', y, ':', x // y, 'sisa', x % y)
        print()
        return x
    
x=int(input('Masukkan X = '))
y=int(input('Masukkan Y = '))
n=int(input('Masukkan banyaknya angka untuk faktorial = ')); print()
print(f'Faktorial dari {n} = {faktorial(n)}'); print()
print(' FPB dari',x,'dan',y,'adalah :',hitung_FPB(x,y))