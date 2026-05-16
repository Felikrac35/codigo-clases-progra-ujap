opcion = 0
suma = float
valor= float
num_n= float
por_n = float
num_not = int
solver = float
solver = 0
num_not = 0
suma = 0.0
while opcion != 3:
    print("\n *** Menu***")
    print("Programa que calcula notas ")
    print("1 calcule su nota")
    print("2 info")
    print("3 salir")
    opcion= int(input("seleccione un valor de 1 a 3 "))
    if opcion == 1:
        solver = 0
        num_not = 0
        suma = 0.0
        num_not=int(input("CUANTAS NOTAS QUIERE CALCULAR: "))
        for n in range(num_not):
            print("examen " + str(n+1)) 
            num_n =float(input("ingrese su nota: ")) 
            por_n=float(input("indique el porcentaje de la nota: "))
            solver = solver + (por_n/100)
            valor = num_n * (por_n/100)
            suma = suma + valor         
            if solver>1:
                
                print("revise los porcentajes pues da mayores a 100%")     
                break     
                
            else:(
                    print("su promedio actual es de: " + str(suma))
                )
    elif opcion == 2:
     print("el programa fue creado el 18 del 4 del 2026")
    elif opcion == 3:
        print("cerrando el programa")
        break
    else:
        print("su valor es incorrecto")