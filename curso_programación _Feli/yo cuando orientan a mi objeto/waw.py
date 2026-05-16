from class_pokemon import Pokemon,pikachu,charmander,bulbasaur,eevee,squirtle

def main():
    while True:
        print("\n=== MENÚ PRINCIPAL ===")
        print("1. Insertar Pokemon")
        print("2. Salir")
        
        opcion_menu = input("\nElige una opción (1-2): ")
        
        if opcion_menu == "2":
            print("¡Hasta luego! Saliendo del programa...")
            break
        
        elif opcion_menu == "1":
            print("\n=== INSERTAR POKEMON ===")
            
            print("\n1. Pokemon básico")
            print("2. Pikachu")
            print("3. Charmander")
            print("4. Bulbasaur")
            print("5. Eevee")
            print("6. Squirtle")
            
            try:
                opcion = int(input("\nElige una opción (1-6): "))
                nombre = input("Nombre del Pokemon: ")
                tipo_1 = input("Tipo del Pokemon: ")
                tipo_2= input("Tipo secundario del pokemon si solo tiene uno dejalo vacio: ")
                nivel = int(input("nivel del pokemon: "))
                
                if opcion == 1:
                    pokemon = Pokemon(nombre, tipo_1,tipo_2,nivel)
                elif opcion == 2:
                    pokemon = pikachu(nombre, tipo_1,tipo_2,nivel)
                elif opcion == 3:
                    pokemon = charmander(nombre, tipo_1,tipo_2,nivel)
                elif opcion  == 4:
                    pokemon = bulbasaur(nombre, tipo_1,tipo_2,nivel)
                elif opcion == 5:
                    pokemon = eevee(nombre, tipo_1,tipo_2,nivel)
                elif opcion == 6 :
                    pokemon = squirtle(nombre, tipo_1,tipo_2,nivel)
                else:
                    print("Opción no válida")
                    continue
                
                print("\n--- POKEMON CREADO ---")
                pokemon.descripcion()
                
                if isinstance(pokemon, pikachu):
                    print(pokemon.ataque(1))
                    
            except ValueError:
                print("Error: Por favor ingresa un número válido")
        else:
            print("Opción no válida. Por favor elige 1 o 2.")

if __name__ == "__main__":
    main()
   