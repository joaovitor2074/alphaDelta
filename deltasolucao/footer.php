<footer class="bg-gradient-to-b from-gray-900 to-gray-950 text-white pt-16 pb-8">
  <div class="container mx-auto px-6">

    <!-- Main Footer -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">

      <!-- Company Info -->
      <div class="lg:col-span-2">
        <div class="flex items-center space-x-4 mb-6">
          <img 
            src="<?php echo get_template_directory_uri(); ?>/assets/img/Alpha_delta_2.png"
            alt="Alpha Delta"
            class="h-16 w-auto"
            onerror="this.src='https://via.placeholder.com/200x80/FF6B00/ffffff?text=Alpha+Delta'"
          />
          <div>
            <div class="text-3xl font-bold">
              <span class="text-orange-500">Alpha</span>
              <span class="text-blue-400">Delta</span>
            </div>
            <div class="text-gray-400">Tecnologia & Inovação</div>
          </div>
        </div>

        <p class="text-gray-400 mb-6 max-w-lg">
          Especialistas em desenvolvimento de sistemas e soluções com Inteligência Artificial.
          Transformamos desafios complexos em soluções tecnológicas eficientes e escaláveis.
        </p>

        <!-- Social -->
        <div class="flex space-x-4">
          <a href="#" class="text-gray-400 hover:text-blue-400"><i class="fab fa-linkedin fa-lg"></i></a>
          <a href="#" class="text-gray-400 hover:text-pink-500"><i class="fab fa-instagram fa-lg"></i></a>
          <a href="#" class="text-gray-400 hover:text-blue-600"><i class="fab fa-facebook fa-lg"></i></a>
          <a href="#" class="text-gray-400 hover:text-gray-300"><i class="fab fa-github fa-lg"></i></a>
        </div>
      </div>

      <!-- Services -->
      <div>
        <h3 class="text-xl font-bold mb-6 text-orange-500">Nossos Serviços</h3>
        <ul class="space-y-3">
          <li><a href="#" class="footer-link">Desenvolvimento de Sistemas</a></li>
          <li><a href="#" class="footer-link">Integração de Plataformas</a></li>
          <li><a href="#" class="footer-link">Soluções com IA</a></li>
          <li><a href="#" class="footer-link">Consultoria em TI</a></li>
          <li><a href="#" class="footer-link">Manutenção de Sistemas</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div>
        <h3 class="text-xl font-bold mb-6 text-blue-400">Entre em Contato</h3>
        <ul class="space-y-4">
          <li class="flex space-x-3">
            <i class="fas fa-map-marker-alt text-orange-500 mt-1"></i>
            <span class="text-gray-400">
              Av. Paulista, 1000<br>
              São Paulo - SP, 01310-100
            </span>
          </li>

          <li class="flex space-x-3">
            <i class="fas fa-phone text-orange-500"></i>
            <span class="text-gray-400">(11) 99999-9999</span>
          </li>

          <li class="flex space-x-3">
            <i class="fas fa-envelope text-orange-500"></i>
            <span class="text-gray-400">contato@alphadelta.com</span>
          </li>

          <li class="pt-4">
            <a 
              href="https://wa.me/5511999999999"
              target="_blank"
              class="inline-flex items-center space-x-2 bg-gradient-to-r from-green-600 to-green-500 text-white font-semibold py-3 px-6 rounded-xl"
            >
              <i class="fab fa-whatsapp"></i>
              <span>WhatsApp</span>
            </a>
          </li>
        </ul>
      </div>
    </div>

    <!-- Newsletter -->
    <div class="bg-gradient-to-r from-orange-500/10 to-blue-500/10 border border-orange-500/20 rounded-2xl p-8 mb-12">
      <div class="flex flex-col md:flex-row items-center justify-between">
        <div class="mb-6 md:mb-0">
          <h3 class="text-2xl font-bold mb-2">Fique por Dentro</h3>
          <p class="text-gray-400">Receba novidades sobre tecnologia e IA</p>
        </div>

        <form class="flex flex-col sm:flex-row gap-4 w-full md:w-auto">
          <input type="email" placeholder="Seu melhor e-mail"
            class="px-6 py-3 rounded-xl bg-gray-800 border border-gray-700 text-white">
          <button class="bg-gradient-to-r from-orange-600 to-blue-500 text-white font-semibold py-3 px-8 rounded-xl">
            Inscrever
          </button>
        </form>
      </div>
    </div>

    <!-- Bottom -->
    <div class="border-t border-gray-800 pt-8">
      <div class="flex flex-col md:flex-row justify-between items-center">
        <div class="text-gray-500 text-sm mb-4 md:mb-0">
          &copy; <?php echo date('Y'); ?> AlphaDelta. Todos os direitos reservados.
        </div>

        <div class="flex flex-wrap gap-6 text-sm">
          <a href="#" class="footer-link">Termos de Uso</a>
          <a href="#" class="footer-link">Política de Privacidade</a>
          <a href="#" class="footer-link">Cookies</a>
          <a href="#" class="footer-link">Mapa do Site</a>
        </div>
      </div>
    </div>

    <!-- Tech Badges -->
    <div class="mt-8 flex flex-wrap justify-center gap-6 opacity-50">
      <span class="tech-badge">React</span>
      <span class="tech-badge">Node.js</span>
      <span class="tech-badge">Python</span>
      <span class="tech-badge">AI/ML</span>
      <span class="tech-badge">Cloud</span>
      <span class="tech-badge">DevOps</span>
    </div>

  </div>

  <?php wp_footer(); ?>
</footer>
</body>
</html>
