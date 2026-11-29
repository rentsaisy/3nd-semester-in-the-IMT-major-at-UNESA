class Matematika:
    def tambah(self, a=None, b=None, c=None):
        if a is not None and b is not None and c is not None:
            print(f"Menjumlahkan tiga angka: {a} + {b} + {c}")
            return a + b + c

        elif a is not None and b is not None:
            print(f"Menjumlahkan dua angka: {a} + {b}")
            return a + b 
        else:
            print("Parameter tidak cukup!")
            return None

m = Matematika()

print("Tambah 2 angka:", m.tambah(2, 3))
print("Tambah 3 angka:", m.tambah(1, 2, 3))
print("Tambah 1 angka:", m.tambah(10))
