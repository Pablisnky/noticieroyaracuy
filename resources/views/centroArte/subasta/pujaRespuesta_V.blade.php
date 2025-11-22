
<div class="main">

    <div class="receipt-container">
        <header class="receipt-header">
            <div class="icon-success">&#10003;</div>
            <h1>La obra temporalmente es suya</h1>
            <p class="subtitle">Le informaremos si algún coleccionista supera su oferta.</p>
        </header>

        <div class="receipt-details">
            <div class="detail-group">
                <span class="label">Referencia de Transacción:</span>
                <span class="value">#ABC-7890123456</span>
            </div>
            
            <div class="detail-group">
                <span class="label">Fecha y Hora:</span>
                <span class="value">08 / Nov / 2025, 21:11h</span>
            </div>
            
            <div class="detail-group">
                <span class="label">Monto Total:</span>
                <span class="value amount">$150.00 USD</span>
            </div>
        </div>
        
        <div class="receipt-footer">
            <a href="index.html" class="cta-button">Volver a la subasta</a>
            <!-- <a href="#" class="link-download">Descargar comprobante (PDF)</a> -->
        </div>
        
        <!-- <p class="disclaimer">Guarde esta referencia para futuras consultas.</p> -->
    </div>

</div>


<style>
/* 1. Reset Básico y Tipografía */
.main {
    font-family: 'Montserrat', sans-serif;
    background-color: #f8f8f8; 
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

/* 2. Contenedor Principal (Tarjeta Minimalista) */
.receipt-container {
    background-color: #ffffff;
    border: 1px solid #e0e0e0; /* Borde sutil */
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); /* Sombra muy discreta */
    padding: 40px 30px;
    padding-bottom: 5px;
    max-width: 450px;
    width: 90%;
    text-align: center;
    
    /* 🔑 NUEVO: Fondo sutil de imagen 🔑 */
     /* background-image: url('{{ asset('/images/centroArte/subasta/subasta_' . $recibePuja['id_subasta'] .'/' . $recibePuja['archivoImagenObra']) }}') */
    background-image: url('Rosa_01.jpeg'); /* Cambia a tu imagen */
    background-size: cover; /* Cubre todo el contenedor */
    background-position: center; /* Centra la imagen */
    background-repeat: no-repeat; /* Evita que la imagen se repita */
    
    display: flex; /* Activar Flexbox */
    flex-direction: column; /* Organizar contenido verticalmente */
    justify-content: space-between; /* Distribuye el espacio entre los hijos */
    min-height: 470px; /* Asegura un espacio mínimo visible (ajusta este valor) */
}

/* 3. Encabezado y Éxito */
.receipt-header {
    margin-bottom: 30px;
}

.icon-success {
    display: inline-block;
    width: 50px;
    height: 50px;
    line-height: 50px;
    font-size: 30px;
    color: #ffffff;
    background-color: #4CAF50; /* Verde de éxito sutil */
    border-radius: 50%;
    margin-bottom: 15px;
    font-weight: 600;
}

.receipt-header h1 {
    font-size: 1.8rem;
    font-weight: 600;
    color: #1a1a1a;
    margin-bottom: 5px;
}

.subtitle {
    font-size: 1rem;
    color: black;
    font-weight: 300;
}

/* 4. Detalles de la Transacción (Elegancia con Líneas Discretas) */
.receipt-details {
    border-top: 1px solid #eeeeee;
    border-bottom: 1px solid #eeeeee;
    padding: 20px 0;
    margin-bottom: 0;
}

.detail-group {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    padding: 0 5px;
}

.label {
    font-weight: 400;
    color: #555555;
    text-align: left;
    flex-grow: 1;
}

.value {
    font-weight: 600;
    color: #1a1a1a;
    text-align: right;
}

.amount {
    color: #4CAF50; /* Resalta el monto */
    font-size: 1.1rem;
}

/* 5. Footer y Botones */
.receipt-footer {
    display: flex;
    flex-direction: column;
    /* gap: 15px; */
    /* margin-bottom: 10px; */
    display: flex;
    flex-direction: column;
    gap: 15px;
    
    /* 🔑 Esto empuja el footer lo más abajo posible 🔑 */
    margin-top: auto;     
    margin-bottom: 0; /* Asegura que no haya margen debajo */
    padding-top: 20px; /* Añade un poco de espacio sobre el footer si lo deseas */
    
}

.cta-button {
    text-decoration: none;
    padding: 12px 20px;
    background-color: #1a1a1a;
    color: #ffffff;
    border-radius: 8px;
    font-weight: 600;
    transition: background-color 0.3s;
    display: block;
}

.cta-button:hover {
    background-color: #333333;
}

.link-download {
    color: #777777;
    text-decoration: none;
    font-size: 0.95rem;
    transition: color 0.3s;
}

.link-download:hover {
    color: #1a1a1a;
}

.disclaimer {
    font-size: 0.8rem;
    color: #aaaaaa;
    margin-top: 15px;
}
</style>

<style>
/* 🔑 NUEVO: Capa translúcida sobre la imagen de fondo 🔑 */
.receipt-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5); /* Capa blanca semi-transparente */
    z-index: 1; /* Asegura que esté por encima de la imagen, pero debajo del contenido */
    border-radius: 12px; /* Coincide con el border-radius del contenedor */
}

/* Ajustar z-index para que el CONTENIDO esté sobre la capa translúcida */
.receipt-container > * { /* Selecciona todos los hijos directos del contenedor */
    position: relative;
    z-index: 2; /* Mayor que el z-index del ::before */
    color: white; /* Cambia el color del texto a blanco si la capa es oscura */
}

/* Ajusta el color del texto para el body o elementos específicos si es necesario */
.receipt-header h1,
.subtitle,
.label,
.value,
.amount {
    color: white; 
    text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.7); 
} 

</style>