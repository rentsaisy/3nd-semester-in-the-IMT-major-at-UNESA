class Kalkulator:
    # Nilai default None membantu membedakan argumen yang tidak diberikan.
    def hitung(self, angka1, angka2=None, angka3=None):
        if angka2 is None:
            print("Kesalahan: masukkan minimal 2 angka.")
            return

        if angka3 is None:
            hasil = angka1 + angka2
            print(f"Hasil penjumlahan 2 angka: {hasil}")
        else:
            hasil = angka1 + angka2 + angka3
            print(f"Hasil penjumlahan 3 angka: {hasil}")


def minta_angka(pesan):
    while True:
        try:
            return int(input(pesan))
        except ValueError:
            print("Input tidak valid. Masukkan angka.")


if __name__ == "__main__":
    kalkulator = Kalkulator()

    print("=== Kalkulator Penjumlahan ===")
    pilihan = input("Pilih jumlah angka (2 atau 3): ").strip()

    if pilihan == "2":
        angka1 = minta_angka("Masukkan angka pertama: ")
        angka2 = minta_angka("Masukkan angka kedua: ")
        kalkulator.hitung(angka1, angka2)
    elif pilihan == "3":
        angka1 = minta_angka("Masukkan angka pertama: ")
        angka2 = minta_angka("Masukkan angka kedua: ")
        angka3 = minta_angka("Masukkan angka ketiga: ")
        kalkulator.hitung(angka1, angka2, angka3)
    else:
        print("Pilihan tidak valid. Pilih 2 atau 3.")

    # Contoh pemanggilan dengan parameter kurang sesuai spesifikasi tugas
    print("\nContoh pemanggilan dengan parameter kurang:")
    kalkulator.hitung(10)
