<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Unidad 1 | Portafolio</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>

<body>
  <!-- HEADER + NAV (igual que index para consistencia) -->
  <header class="hero-header">
    <div class="container py-4">
      <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
        <div>
          <h1 class="mb-1">Unidad 1</h1>
          <p class="mb-0 opacity-75">Introducción al Desarrollo Web Orientado a Servicios</p>
        </div>
        <a href="index.html" class="btn btn-light">
          <i class="bi bi-arrow-left me-2"></i>Regresar al Inicio
        </a>
      </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark hero-nav">
      <div class="container">
        <a class="navbar-brand fw-semibold" href="index.html"><i class="bi bi-folder2-open me-2"></i>Portafolio</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto gap-lg-2">
            <li class="nav-item"><a class="nav-link active" href="unidad1.php">Unidad 1</a></li>
            <li class="nav-item"><a class="nav-link" href="unidad2.php">Unidad 2</a></li>
            <li class="nav-item"><a class="nav-link" href="unidad3.php">Unidad 3</a></li>
            <li class="nav-item"><a class="nav-link" href="unidad4.php  ">Unidad 4</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-5">
    <!-- Intro -->
    <section class="p-4 p-md-5 rounded-4 shadow-sm bg-white">
      <h2 class="mb-2">Propósito de la Unidad</h2>
      <p class="text-muted mb-0">
        En esta unidad se estudia el paradigma del desarrollo orientado a servicios, la arquitectura SOA y
        los estándares más utilizados para construir e integrar servicios (XML, SOAP, WSDL, UDDI y REST),
        así como el concepto de aplicaciones web híbridas (Mashup).
      </p>
    </section>

    <!-- 1. Paradigma -->
    <section class="mt-4">
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="card shadow-sm border-0 rounded-4 h-100">
            <div class="card-body p-4">
              <h3 class="mb-3"><i class="bi bi-diagram-3 me-2"></i>1) Paradigma orientado a servicios</h3>

              <h5 class="mt-3">¿Qué es?</h5>
              <p class="text-muted">
                Es un enfoque donde la funcionalidad del sistema se organiza en <b>servicios</b> independientes
                que se comunican mediante la red, con interfaces bien definidas. Cada servicio cumple una función
                específica (por ejemplo: autenticación, pagos, catálogo, notificaciones).
              </p>

              <h5 class="mt-3">Servicios en la nube (ejemplos)</h5>
              <ul class="text-muted">
                <li><b>IaaS</b>: infraestructura (servidores, redes, almacenamiento).</li>
                <li><b>PaaS</b>: plataforma para ejecutar/desplegar apps (runtime, BD, herramientas).</li>
                <li><b>SaaS</b>: software listo para usar (correo, CRM, suites ofimáticas).</li>
              </ul>

              <h5 class="mt-3">Características de aplicaciones orientadas a servicios</h5>
              <ul class="text-muted">
                <li><b>Modularidad</b>: se divide en componentes/servicios.</li>
                <li><b>Reutilización</b>: un servicio puede usarse por varios sistemas.</li>
                <li><b>Interoperabilidad</b>: puede comunicarse con tecnologías distintas.</li>
                <li><b>Escalabilidad</b>: se escala un servicio específico sin escalar todo.</li>
                <li><b>Mantenibilidad</b>: cambios aislados con menor impacto global.</li>
              </ul>

              <h5 class="mt-3">Aplicaciones web híbridas (Mashup)</h5>
              <p class="text-muted mb-0">
                Un Mashup combina información/funcionalidad de <b>múltiples fuentes</b> (APIs) en una sola interfaz.
                Ejemplo: mostrar mapa + clima + recomendaciones en una misma página consumiendo varias APIs.
              </p>
            </div>
          </div>
        </div>

        <!-- 2. SOA -->
        <div class="col-lg-6">
          <div class="card shadow-sm border-0 rounded-4 h-100">
            <div class="card-body p-4">
              <h3 class="mb-3"><i class="bi bi-layers me-2"></i>2) Arquitectura Orientada a Servicios (SOA)</h3>

              <h5 class="mt-3">Definición</h5>
              <p class="text-muted">
                SOA es un estilo de arquitectura donde un sistema se construye mediante un conjunto de <b>servicios</b>
                que se publican, descubren y consumen a través de una red. Busca estandarizar la comunicación
                entre aplicaciones.
              </p>

              <h5 class="mt-3">Principios de diseño aplicados a servicios</h5>
              <ul class="text-muted">
                <li><b>Bajo acoplamiento</b>: el consumidor no depende de la implementación interna.</li>
                <li><b>Contrato</b>: cada servicio expone una interfaz/contrato claro (entradas/salidas).</li>
                <li><b>Autonomía</b>: controla su lógica y recursos.</li>
                <li><b>Reusabilidad</b>: diseñado para múltiples escenarios.</li>
                <li><b>Composición</b>: servicios combinables para procesos más grandes.</li>
                <li><b>Descubribilidad</b>: fácil de encontrar y entender (documentación/registro).</li>
              </ul>

              <h5 class="mt-3">Estándares relacionados con servicios</h5>
              <div class="accordion" id="standards">
                <div class="accordion-item">
                  <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#xml">
                      XML
                    </button>
                  </h2>
                  <div id="xml" class="accordion-collapse collapse show" data-bs-parent="#standards">
                    <div class="accordion-body text-muted">
                      Lenguaje de marcado para estructurar datos. Se usa mucho en servicios tradicionales (SOAP) y para intercambio de información.
                    </div>
                  </div>
                </div>

                <div class="accordion-item">
                  <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#soap">
                      SOAP
                    </button>
                  </h2>
                  <div id="soap" class="accordion-collapse collapse" data-bs-parent="#standards">
                    <div class="accordion-body text-muted">
                      Protocolo de mensajería basado en XML. Define un formato estricto para peticiones/respuestas y suele usar WSDL.
                    </div>
                  </div>
                </div>

                <div class="accordion-item">
                  <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#wsdl">
                      WSDL
                    </button>
                  </h2>
                  <div id="wsdl" class="accordion-collapse collapse" data-bs-parent="#standards">
                    <div class="accordion-body text-muted">
                      Describe el “contrato” de un servicio SOAP: operaciones disponibles, tipos de datos, ubicación del servicio, etc.
                    </div>
                  </div>
                </div>

                <div class="accordion-item">
                  <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#uddi">
                      UDDI
                    </button>
                  </h2>
                  <div id="uddi" class="accordion-collapse collapse" data-bs-parent="#standards">
                    <div class="accordion-body text-muted">
                      Registro/directorio para publicar y descubrir servicios (más común en entornos empresariales).
                    </div>
                  </div>
                </div>

                <div class="accordion-item">
                  <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#rest">
                      REST
                    </button>
                  </h2>
                  <div id="rest" class="accordion-collapse collapse" data-bs-parent="#standards">
                    <div class="accordion-body text-muted">
                      Estilo arquitectónico para APIs web basado en recursos y métodos HTTP (GET, POST, PUT, DELETE). Frecuente con JSON.
                    </div>
                  </div>
                </div>
              </div>

              <div class="alert alert-secondary mt-4 mb-0">
                <b>Tip para evidencias:</b> agrega capturas de Postman / Thunder Client y ejemplos de endpoints (aunque sea demo).
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Evidencias (placeholder) -->
    <section class="mt-4 p-4 rounded-4 shadow-sm bg-white">
      <h3 class="mb-2">Evidencias de la Unidad (agrega las tuyas)</h3>
      <ul class="text-muted mb-0">
        <li>Resumen / investigación (PDF o texto).</li>
        <li>Mapa conceptual SOA / comparativa SOAP vs REST.</li>
        <li>Ejemplos: request/response de una API (capturas).</li>
        <li>Conclusión personal de la unidad.</li>
      </ul>
    </section>
  </main>

  <footer class="footer mt-5">
    <div class="container py-4">
      <div class="opacity-75">Ernesto Daniel Morales Arellano • Universidad Tecnológica de México • Desarrollo Web Orientado a Servicios • 2026</div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
