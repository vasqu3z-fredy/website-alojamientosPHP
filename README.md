🧩 Requisitos previos

Asegúrate de tener instalado:

PHP 8.1+
 (con extensiones pdo_mysql, mbstring, openssl)

MySQL Server + Workbench

Node.js + npm

Visual Studio Code (recomendado)

⚙️ Instalación paso a paso

1️⃣ Clonar el repositorio
```bash
git clone https://github.com/tuusuario/proyecto-alojamientos.git
cd proyecto-alojamientos
```

2️⃣ Instalar dependencias de Node
```bash
npm install
```

3️⃣ Crear la base de datos en MySQL

Abre MySQL Workbench

Ejecuta los scripts en orden:

SOURCE database/schema.sql;
SOURCE database/seeds.sql;


Esto creará la base alojamientos con sus tablas (users, lodgings, user_lodgings).

4️⃣ Configurar variables de entorno
Crea un archivo .env en la raíz:
```bash
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=alojamientos
DB_USER=root
DB_PASS=tu_password_mysql
APP_DEBUG=true
```



⚠️ Agrega .env y node_modules al .gitignore para que no se suban a GitHub.

5️⃣ Levantar los servidores
Abre dos terminales en VS Code:

🔹 Terminal 1 (PHP server)
```bash
php -S 127.0.0.1:8000 -t public
```

🔹 Terminal 2 (BrowserSync con recarga automática)
```bash
npm run serve
```

Luego abre en tu navegador:
👉 http://localhost:3000

👥 Usuarios de prueba
Rol	Email	Contraseña
Admin	admin@demo.test
	admin123
Usuario	user@demo.test
	user123

Si los usuarios no existen, el sistema los crea automáticamente al iniciar por primera vez (bootstrap en public/index.php).
