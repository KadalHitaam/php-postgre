def linear_search(arr, target):
    for i in range(len(arr)):
        if arr[i] == target:
            return i
        return -1
print(linear_search([5, 3, 8, 6], 8))

def bubble_sort(arr):
    n = len(arr)
    for i in range(n):
        for j in range(0, n-i-1):
            if arr[j] > arr[j+1]:
                arr[j], arr[j+1] = arr[j+1], arr[j]
                
arr = [64, 34, 25, 12, 22, 11, 90]
bubble_sort(arr)
print("Sorted Array:", arr)
    