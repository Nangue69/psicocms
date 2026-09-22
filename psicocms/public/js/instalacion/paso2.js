document.addEventListener('DOMContentLoaded', () => {
    const password = document.getElementById('password');
    const repetir = document.getElementById('password_confirmation');
    const relleno = document.getElementById('fuerza-relleno');
    const texto = document.getElementById('fuerza-texto');
    const coincidencia = document.getElementById('coincidencia');
    const telefono = document.getElementById('telefono');

    const NIVELES = [
        { ancho: '0%', color: '#dde5ee', texto: 'Escribe una contraseña' },
        { ancho: '25%', color: '#c0392b', texto: 'Muy débil' },
        { ancho: '50%', color: '#d98324', texto: 'Mejorable' },
        { ancho: '75%', color: '#a8760e', texto: 'Aceptable' },
        { ancho: '100%', color: '#2e7d5b', texto: 'Buena contraseña' },
    ];

    const calcularFuerza = (valor) => {
        if (!valor) {
            return 0;
        }

        let puntos = 0;
        if (valor.length >= 8) puntos += 1;
        if (valor.length >= 12) puntos += 1;
        if (/[a-zA-Z]/.test(valor) && /\d/.test(valor)) puntos += 1;
        if (/[^a-zA-Z0-9]/.test(valor)) puntos += 1;

        return Math.min(puntos, 4) || 1;
    };

    const comprobarCoincidencia = () => {
        if (!repetir.value) {
            coincidencia.textContent = '';
            return;
        }

        const iguales = password.value === repetir.value;
        coincidencia.textContent = iguales ? 'Las contraseñas coinciden' : 'Las contraseñas no coinciden';
        coincidencia.style.color = iguales ? '#2e7d5b' : '#c0392b';
    };

    if (password && relleno) {
        password.addEventListener('input', () => {
            const nivel = NIVELES[calcularFuerza(password.value)];
            relleno.style.width = nivel.ancho;
            relleno.style.backgroundColor = nivel.color;
            texto.textContent = nivel.texto;
            comprobarCoincidencia();
        });
    }

    if (repetir) {
        repetir.addEventListener('input', comprobarCoincidencia);
    }

    if (telefono) {
        telefono.addEventListener('input', () => {
            const limpio = telefono.value.replace(/[^\d+\s]/g, '');

            if (limpio !== telefono.value) {
                telefono.value = limpio;
            }
        });
    }
});
