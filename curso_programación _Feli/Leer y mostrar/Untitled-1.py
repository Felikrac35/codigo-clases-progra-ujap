# -*- coding: utf-8 -*-
import os

# Colores ANSI para la consola
class Colores:
    ROJO = "\033[91m"
    VERDE = "\033[92m"
    AMARILLO = "\033[93m"
    AZUL = "\033[94m"
    RESET = "\033[0m"

# Funciones de ejemplo
def opcion1():
    print(f"{Colores.VERDE}Has elegido la opción 1: Mostrar saludo.{Colores.RESET}")
    input("Presiona Enter para continuar...")

def opcion2():
    print(f"{Colores.AZUL}Has elegido la opción 2: Mostrar información.{Colores.RESET}")
    input("Presiona Enter para continuar...")

def salir():
    print(f"{Colores.ROJO}Saliendo del programa...{Colores.RESET}")

# Función para mostrar el menú
def mostrar_menu():
    os.system("cls" if os.name == "nt" else "clear")  # Limpia la pantalla
    print(f"{Colores.AMARILLO}=== MENÚ PRINCIPAL ==={Colores.RESET}")
    print("1. Saludo")
    print("2. Información")
    print("3. Salir")

# Programa principal
def main():
    while True:
        mostrar_menu()
        opcion = input(f"{Colores.AZUL}Selecciona una opción: {Colores.RESET}")

        if opcion == "1":
            opcion1()
        elif opcion == "2":
            opcion2()
        elif opcion == "3":
            salir()
            break
        else:
            print(f"{Colores.ROJO}Opción inválida. Intenta de nuevo.{Colores.RESET}")
            input("Presiona Enter para continuar...")

if __name__ == "__main__":
    main()
                         