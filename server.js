/**
 * Script de inicio para desarrollo con Node.js / npm
 * Permite ejecutar `npm run dev` o `npm start`
 */
const { spawn, execSync } = require('child_process');
const fs = require('fs');
const path = require('path');

// Buscar el ejecutable de PHP
function getPhpBinary() {
  const possiblePaths = [
    'php',
    'C:\\xampp\\php\\php.exe',
    'C:\\php\\php.exe',
    'C:\\Program Files\\PHP\\php.exe'
  ];

  for (const bin of possiblePaths) {
    try {
      execSync(`"${bin}" -v`, { stdio: 'ignore' });
      return bin;
    } catch {
      // Intentar la siguiente ruta
    }
  }
  return null;
}

const phpBin = getPhpBinary();
if (!phpBin) {
  console.error('\x1b[31m[ERROR] No se encontró el ejecutable de PHP en el sistema ni en C:\\xampp\\php\\php.exe\x1b[0m');
  console.error('Por favor asegúrate de tener XAMPP instalado o PHP configurado en tu PATH.');
  process.exit(1);
}

const port = process.env.PORT || 8099;
const host = '127.0.0.1';
const url = `http://${host}:${port}/`;

console.log('\x1b[36m====================================================\x1b[0m');
console.log('\x1b[32m  El Placer de la Mascota — Servidor de Desarrollo\x1b[0m');
console.log('\x1b[36m====================================================\x1b[0m');
console.log(`> PHP Binario:  ${phpBin}`);
console.log(`> URL Local:    \x1b[34m${url}\x1b[0m`);
console.log(`> DocumentRoot: public/`);
console.log(`> Router:       public/router.php`);
console.log('\x1b[33m> Presiona Ctrl + C para detener el servidor.\x1b[0m\n');

// Iniciar servidor PHP embebido con public/ como docroot
const args = ['-S', `${host}:${port}`, '-t', 'public', 'public/router.php'];
const phpProcess = spawn(phpBin, args, {
  cwd: __dirname,
  stdio: 'inherit'
});

// Abrir navegador automáticamente tras 1 segundo
setTimeout(() => {
  try {
    const startCmd = process.platform === 'win32' ? `start ${url}` : `open ${url}`;
    execSync(startCmd);
  } catch {
    // Si no puede abrirlo automáticamente, no es crítico
  }
}, 1000);

phpProcess.on('close', (code) => {
  console.log(`\nServidor detenido con código: ${code}`);
  process.exit(code || 0);
});

process.on('SIGINT', () => {
  phpProcess.kill('SIGINT');
  process.exit(0);
});

process.on('SIGTERM', () => {
  phpProcess.kill('SIGTERM');
  process.exit(0);
});

