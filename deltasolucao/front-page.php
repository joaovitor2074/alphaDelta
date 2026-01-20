<?php get_header(); ?>

<main class="min-h-screen bg-gradient-to-b from-white to-gray-50">

  <!-- HERO -->
  <section id="home" class="relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-orange-500/5 via-transparent to-blue-500/5"></div>

    <div class="container mx-auto px-6 py-20 md:py-32 relative text-center">
      <div class="inline-flex items-center space-x-2 bg-gradient-to-r from-orange-500/10 to-blue-500/10 px-4 py-2 rounded-full mb-6 border border-orange-500/20">
        <span class="w-2 h-2 bg-orange-500 rounded-full animate-pulse"></span>
        <span class="text-orange-600 font-medium">Transformação Digital com IA</span>
      </div>

      <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
        Desenvolvimento de sistemas e
        <span class="block text-transparent bg-clip-text bg-gradient-to-r from-orange-600 to-blue-600">
          integração de plataformas com IA
        </span>
      </h1>

      <p class="text-xl text-gray-600 mb-10 max-w-3xl mx-auto">
        Criamos soluções digitais sob medida para automatizar processos,
        integrar sistemas e gerar resultados reais para seu negócio.
      </p>

      <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <a href="#contact"
          class="bg-gradient-to-r from-orange-600 to-blue-500 text-white font-semibold py-4 px-8 rounded-xl text-lg hover:scale-105 transition">
          Falar com um especialista
        </a>

        <a href="#solutions"
          class="border-2 border-orange-500 text-orange-600 py-4 px-8 rounded-xl text-lg hover:bg-orange-50 transition">
          Ver Portfólio
        </a>
      </div>
    </div>
  </section>

  <!-- SERVICES -->
  <section id="solutions" class="py-20 bg-gradient-to-b from-white to-gray-50">
    <div class="container mx-auto px-6 text-center">
      <h2 class="text-4xl font-bold mb-6">Nossas Especialidades</h2>
      <p class="text-gray-600 max-w-2xl mx-auto mb-16">
        Soluções completas em tecnologia e inteligência artificial
      </p>

      <div class="grid md:grid-cols-3 gap-8">
        <!-- Card -->
        <div class="bg-white border rounded-2xl p-8 shadow-lg">
          <i class="fas fa-code text-4xl text-orange-600 mb-4"></i>
          <h3 class="text-2xl font-bold mb-4">Desenvolvimento de Sistemas</h3>
          <p class="text-gray-600">
            Sistemas web personalizados para empresas e instituições.
          </p>
        </div>

        <div class="bg-white border rounded-2xl p-8 shadow-lg">
          <i class="fas fa-plug text-4xl text-blue-600 mb-4"></i>
          <h3 class="text-2xl font-bold mb-4">Integração de Plataformas</h3>
          <p class="text-gray-600">
            Integração entre APIs, sistemas e serviços externos.
          </p>
        </div>

        <div class="bg-white border rounded-2xl p-8 shadow-lg">
          <i class="fas fa-robot text-4xl text-purple-600 mb-4"></i>
          <h3 class="text-2xl font-bold mb-4">Soluções com IA</h3>
          <p class="text-gray-600">
            Automação e inteligência artificial aplicada a negócios.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section id="contact" class="py-20">
    <div class="container mx-auto px-6 text-center">
      <div class="bg-gradient-to-r from-orange-500/10 to-blue-500/10 p-12 rounded-3xl">
        <h2 class="text-4xl font-bold mb-6">
          Pronto para transformar seu negócio?
        </h2>

        <a href="https://wa.me/5511999999999"
          class="inline-flex items-center gap-3 bg-green-600 text-white font-semibold py-5 px-10 rounded-xl text-lg hover:scale-105 transition">
          <i class="fab fa-whatsapp text-2xl"></i>
          Falar no WhatsApp
        </a>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>
