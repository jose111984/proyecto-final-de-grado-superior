
        const urlParams = new URLSearchParams(window.location.search);
        const reservaID = urlParams.get('id');
        const recargo = urlParams.get('recargo');
        const mensaje = urlParams.get('mensaje');

       
        document.getElementById('reservaID').textContent = reservaID;
        document.getElementById('mensajeRecargo').textContent = mensaje ? mensaje : 'No se aplicó recargo.';