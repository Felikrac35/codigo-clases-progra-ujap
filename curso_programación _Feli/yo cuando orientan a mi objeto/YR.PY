def crear_usuario(nombre,rol="usuario",activo="true"):
    return{
            "nombre":nombre,
            "rol":rol,
            "activo":activo
        }

usuaro1 = crear_usuario("Carlos")
usuaro2 = crear_usuario("Maria", "admin")
usuario3 = crear_usuario("luis",activo=False)
print(usuaro1)
print(usuaro2)
print(usuario3)