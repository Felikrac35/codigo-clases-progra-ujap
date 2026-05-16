#desarrolar un programa en python que permita gestionar calificaciones de estudiantes por un menu 
#interactivo el programa debe usar una lista, un diccionario bucle condicionales y operadores logicos
# la lista de estudiantes tiene que tener nombre apellido clave genero cedula y nota
estudiantes=[]
estudiante={}
opcion = 0
suma = float
nombre=str
apellido=str
clave=str
cedula=str
genero=str
nota=float
while True:
    print("\n *** Menu***")
    print("Programa que calcula notas ")
    print("1 agregar estudiantes")
    print("2 ver estudiantes")
    print("3 calcular promedio de la seccion")
    print("4 salir del programa")
    opcion= int(input("seleccione un valor de 1 a 4 "))
    if opcion == 3:
        suma = 0.0
        #suma = nota estudiante 1 + ....... + nota estudiante n
        suma = suma / (len(estudiante))        
        if (len(estudiantes)) ==0:
            print("no hay estudiantes")
            
        else:
            print("el promedio de la seccion es: " + str(suma))
        
    elif opcion == 2:
            if (len(estudiantes))==0:
                print("no hay estudiantes")
            else:
             for est in estudiantes:
                    estado = "Aprobado" if est['nota'] >= 60 else "Reprobado"
                    print(f"Cédula: {est['cedula']} |  Nombre: {est['nombre']} | Apellido: {est['apellido']} | Nota: {est['nota']}")
    elif opcion == 1:
        print("registro de estudiante")
        nombre= input("Nombre en mayusculas:")
        apellido= input("Apellido en mayusculas: ")
        genero= input("indique su sexo biologico: ")
        clave= input("indique su clave: ")
        nota= float(input("indique su nota: "))
        cedula=input("indique su numero de cedula: ")
        
        if nota < 0 or nota > 20:
                    print("Error: La nota debe estar entre 0 y 20.")
        else:
        
         estudiante = {
        "nombre": nombre,
        "apellido": apellido,
        "clave": clave,
        "genero": genero,
        "cedula": cedula,
        "nota": nota
        }
        estudiantes.append(estudiante)
        print("¡Estudiante " + str(nombre) + " agregado con éxito!")
        continue
    elif opcion == 4:
       print("saliendo del programa")
       break
    else:
        print("su valor es incorrecto")