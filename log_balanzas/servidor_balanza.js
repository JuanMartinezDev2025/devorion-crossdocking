const net = require('net');
const fs = require('fs');
const path = require('path');

const PUERTO = 8080;
const ARCHIVO_PESO = path.join(__dirname, 'ultimo_peso.log');

const server = net.createServer((socket) => {
  console.log('✅ Conexión de la balanza recibida');

  socket.on('data', (data) => {
    const mensaje = data.toString().trim();
    console.log('📥 Peso recibido:', mensaje);

    // Extrae el número (ej. de "0002.68" o "PESO=0002.68")
    const match = mensaje.match(/([\d]+\.\d+)/);
    if (match) {
      let peso = match[1]; // → ejemplo: "0002.68"

      // ✅ Elimina ceros a la izquierda:
      peso = parseFloat(peso).toFixed(2); // → "2.68"

      // Guarda solo el número en el archivo
      fs.writeFileSync(ARCHIVO_PESO, peso, 'utf8');
      console.log('💾 Guardado:', peso); // Solo en consola
    }
  });

  socket.on('end', () => {
    console.log('❌ Conexión cerrada');
  });
});

server.listen(PUERTO, () => {
  console.log(`🚀 Servidor escuchando en el puerto ${PUERTO}`);
});
