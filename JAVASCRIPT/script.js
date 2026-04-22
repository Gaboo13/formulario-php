window.onload = function () {
        const ahora = new Date();
        const formato = ahora.toISOString().slice(0, 16);
        document.getElementById("fecha").value = formato;
      };

console.log("fecha asignada:", formato);