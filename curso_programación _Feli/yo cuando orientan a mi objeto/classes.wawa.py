class Persona:
    nombre = ""
    cedula = ""
    genero = ""
    edad = 0
    ciudad = ""

estudiantes = Persona()

estudiantes.nombre = "Juan"
estudiantes.cedula= "88888"
estudiantes.genero = "si"
estudiantes.edad = 19
estudiantes.ciudad = "Valencia"

profesor = Persona()

profesor.nombre = "Pedro"
profesor.cedula= "11111"
profesor.genero = "si"
profesor.edad = 30
profesor.ciudad = "Valencia"

medico = Persona()

medico.nombre = "Rosa"
medico.cedula= "333333"
medico.genero = "si"
medico.edad = 20
medico.ciudad = "Valencia"

print(medico.nombre,medico.cedula,medico.ciudad,medico.genero,)