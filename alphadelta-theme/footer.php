<?php
/**
 * Footer Template AlphaDelta - ATUALIZADO COM NOVO POSICIONAMENTO
 */
?>
    </main><!-- #main -->

    <!-- ===== FOOTER ATUALIZADO ===== -->
    <footer class="alphadelta-footer bg-gray-900 text-white pt-12 pb-6">
        <div class="container">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                
                <!-- Coluna 1: Logo e Sobre -->
                <div class="lg:col-span-2">
                    <div class="flex items-center space-x-3 mb-6">
                        <img 
                            src="<?php echo get_template_directory_uri(); ?>/assets/img/deltalogo.png" 
                            alt="Alpha Delta" 
                            class="h-14 w-auto"
                            onerror="this.onerror=null; this.src='<?php echo get_template_directory_uri(); ?>/assets/images/Alpha_delta_2.png'"
                        />
                        <div>
                            <div class="text-2xl font-bold">
                                <span class="text-blue-400">Alpha</span>
                                <span class="text-purple-400">Delta</span>
                            </div>
                            <div class="text-sm text-gray-400">Soluções Digitais Modernas</div>
                        </div>
                    </div>
                    <p class="text-gray-300 mb-6 leading-relaxed max-w-2xl">
                        Facilitamos a entrada no digital para novos empreendedores e jovens profissionais. 
                        Criamos sites profissionais, integramos inteligência artificial e automatizamos 
                        atendimento para você focar no que realmente importa: seu negócio.
                    </p>
                    
                    <!-- Missão da empresa -->
                    <div class="bg-gray-800/50 rounded-xl p-4 mb-6 border-l-4 border-blue-500">
                        <p class="text-sm text-gray-300 italic">
                            "Nós cuidamos da parte técnica para você focar no seu negócio."
                        </p>
                    </div>
                    
                    <!-- Social Media -->
                    <div class="flex space-x-3">
                        <a href="#" class="social-icon-footer bg-gray-800 hover:bg-blue-600" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-icon-footer bg-gray-800 hover:bg-blue-700" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-icon-footer bg-gray-800 hover:bg-gray-700" aria-label="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="https://wa.me/5586994529292" target="_blank" class="social-icon-footer bg-gray-800 hover:bg-green-600" aria-label="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Coluna 2: Links Rápidos -->
                <div>
                    <h3 class="footer-title text-lg font-bold mb-6 pb-3 border-b border-gray-800">Para Você</h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="#home" class="footer-link flex items-center group py-2">
                                <div class="w-1.5 h-1.5 rounded-full bg-blue-500 mr-3 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                <span class="text-gray-300 group-hover:text-white transition-colors">Profissionais Liberais</span>
                            </a>
                        </li>
                        <li>
                            <a href="#solucoes" class="footer-link flex items-center group py-2">
                                <div class="w-1.5 h-1.5 rounded-full bg-blue-500 mr-3 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                <span class="text-gray-300 group-hover:text-white transition-colors">Pequenos Empreendedores</span>
                            </a>
                        </li>
                        <li>
                            <a href="#funciona" class="footer-link flex items-center group py-2">
                                <div class="w-1.5 h-1.5 rounded-full bg-blue-500 mr-3 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                <span class="text-gray-300 group-hover:text-white transition-colors">Negócios em Início</span>
                            </a>
                        </li>
                        <li>
                            <a href="#planos" class="footer-link flex items-center group py-2">
                                <div class="w-1.5 h-1.5 rounded-full bg-blue-500 mr-3 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                <span class="text-gray-300 group-hover:text-white transition-colors">Quem Precisa de Presença Digital</span>
                            </a>
                        </li>
                    </ul>
                </div>
                
                <!-- Coluna 3: Serviços -->
                <div>
                    <h3 class="footer-title text-lg font-bold mb-6 pb-3 border-b border-gray-800">Nossas Soluções</h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="#solucoes" class="footer-link flex items-center group py-2">
                                <div class="w-8 h-8 rounded-lg bg-blue-500/20 flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                                    <i class="fas fa-laptop-code text-blue-400"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-white">Sites Profissionais</div>
                                    <div class="text-xs text-gray-400">Presença digital moderna</div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="#solucoes" class="footer-link flex items-center group py-2">
                                <div class="w-8 h-8 rounded-lg bg-purple-500/20 flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                                    <i class="fas fa-robot text-purple-400"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-white">Chatbots com IA</div>
                                    <div class="text-xs text-gray-400">Atendimento inteligente 24/7</div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="#solucoes" class="footer-link flex items-center group py-2">
                                <div class="w-8 h-8 rounded-lg bg-green-500/20 flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                                    <i class="fas fa-cogs text-green-400"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-white">Automação</div>
                                    <div class="text-xs text-gray-400">Processos simplificados</div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="#planos" class="footer-link flex items-center group py-2">
                                <div class="w-8 h-8 rounded-lg bg-yellow-500/20 flex items-center justify-center mr-3 group-hover:scale-110 transition-transform">
                                    <i class="fas fa-headset text-yellow-400"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-white">Suporte Simples</div>
                                    <div class="text-xs text-gray-400">Via WhatsApp direto</div>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Newsletter Simplificada -->
            <div class="bg-gradient-to-r from-gray-800 to-gray-900 rounded-xl p-6 mb-8 border border-gray-700">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div class="mb-4 md:mb-0 md:mr-6">
                        <h3 class="text-xl font-bold mb-2 flex items-center">
                            <i class="fas fa-bullhorn text-blue-400 mr-3"></i>
                            Dicas para seu negócio digital
                        </h3>
                        <p class="text-gray-400">Receba insights sobre presença digital e tecnologia sem complicação</p>
                    </div>
                    <form class="w-full md:w-auto flex newsletter-form-simple">
                        <div class="relative">
                            <input 
                                type="email" 
                                placeholder="seu@email.com" 
                                class="w-full md:w-72 px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900 bg-white"
                                required
                            >
                            <button 
                                type="submit" 
                                class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-blue-600 hover:bg-blue-700 text-white p-2 rounded-md transition-colors"
                            >
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Contato Direto -->
            <div class="mb-8 p-6 bg-gray-800/30 rounded-xl">
                <div class="text-center mb-6">
                    <h3 class="text-2xl font-bold mb-3">Pronto para simplificar seu digital?</h3>
                    <p class="text-gray-400 mb-6">Conversamos pelo WhatsApp, sem compromisso</p>
                    <a 
                        href="https://wa.me/5586994529292"
                        target="_blank"
                        class="inline-flex items-center space-x-3 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-8 py-4 rounded-xl text-lg font-bold transition-all duration-300 hover:shadow-xl transform hover:-translate-y-1 group"
                    >
                        <i class="fab fa-whatsapp text-xl group-hover:scale-110 transition-transform"></i>
                        <span>Falar no WhatsApp Agora</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-2 transition-transform"></i>
                    </a>
                </div>
            </div>
            
            <!-- Informações de Contato -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gray-800/50 rounded-xl p-5 text-center md:text-left">
                    <div class="w-12 h-12 rounded-full bg-blue-500/20 flex items-center justify-center mx-auto md:mx-0 mb-4">
                        <i class="fas fa-map-marker-alt text-blue-400 text-xl"></i>
                    </div>
                    <h4 class="font-bold mb-2">Onde Estamos</h4>
                    <p class="text-gray-400 text-sm">Codó, Maranhão<br>Atendemos todo Brasil</p>
                </div>
                
                <div class="bg-gray-800/50 rounded-xl p-5 text-center md:text-left">
                    <div class="w-12 h-12 rounded-full bg-green-500/20 flex items-center justify-center mx-auto md:mx-0 mb-4">
                        <i class="fab fa-whatsapp text-green-400 text-xl"></i>
                    </div>
                    <h4 class="font-bold mb-2">Atendimento</h4>
                    <p class="text-gray-400 text-sm">(86) 99452-9292<br>Seg a Sex, 8h às 18h</p>
                </div>
                
                <div class="bg-gray-800/50 rounded-xl p-5 text-center md:text-left">
                    <div class="w-12 h-12 rounded-full bg-purple-500/20 flex items-center justify-center mx-auto md:mx-0 mb-4">
                        <i class="fas fa-envelope text-purple-400 text-xl"></i>
                    </div>
                    <h4 class="font-bold mb-2">E-mail</h4>
                    <p class="text-gray-400 text-sm">contato@alphadelta.com.br<br>Respondemos em até 24h</p>
                </div>
            </div>
            
            <!-- Copyright e links -->
            <div class="pt-8 border-t border-gray-800">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="mb-4 md:mb-0 text-center md:text-left">
                        <p class="text-gray-500 text-sm">
                            &copy; <?php echo date('Y'); ?> Delta Soluções Digitais
                            <span class="block md:inline md:ml-2">CNPJ: 12.345.678/0001-90</span>
                        </p>
                        <p class="text-gray-600 text-xs mt-1">
                            Moderno • Confiável • Acessível • Tecnológico sem complicação
                        </p>
                    </div>
                    <div class="flex flex-wrap justify-center gap-4 text-sm">
                        <a href="#" class="text-gray-500 hover:text-gray-300 transition-colors hover:underline">Termos de Uso</a>
                        <span class="text-gray-700">•</span>
                        <a href="#" class="text-gray-500 hover:text-gray-300 transition-colors hover:underline">Política de Privacidade</a>
                        <span class="text-gray-700">•</span>
                        <a href="#faq" class="text-gray-500 hover:text-gray-300 transition-colors hover:underline">Perguntas Frequentes</a>
                    </div>
                </div>
            </div>
            
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" 
            class="fixed bottom-8 right-8 bg-gradient-to-r from-blue-600 to-purple-600 text-white p-3 rounded-full shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-110 hidden z-50 group">
        <i class="fas fa-chevron-up transform group-hover:-translate-y-1 transition-transform"></i>
    </button>

    <?php wp_footer(); ?>
    
    <!-- Footer Scripts -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Back to Top
        const backToTop = document.getElementById('backToTop');
        
        window.addEventListener('scroll', function() {
            if (window.scrollY > 500) {
                backToTop.classList.remove('hidden');
                backToTop.classList.add('animate-fade-in');
            } else {
                backToTop.classList.add('hidden');
            }
        });
        
        backToTop.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Newsletter form
        const newsletterForm = document.querySelector('.newsletter-form-simple');
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const email = this.querySelector('input[type="email"]').value;
                const button = this.querySelector('button');
                
                if (!email || !email.includes('@')) {
                    const input = this.querySelector('input');
                    input.classList.add('border-2', 'border-red-500');
                    setTimeout(() => input.classList.remove('border-2', 'border-red-500'), 2000);
                    return;
                }
                
                // Animação de sucesso
                button.innerHTML = '<i class="fas fa-check"></i>';
                button.classList.remove('bg-blue-600', 'hover:bg-blue-700');
                button.classList.add('bg-green-500', 'hover:bg-green-600');
                
                setTimeout(() => {
                    button.innerHTML = '<i class="fas fa-paper-plane"></i>';
                    button.classList.remove('bg-green-500', 'hover:bg-green-600');
                    button.classList.add('bg-blue-600', 'hover:bg-blue-700');
                    this.reset();
                }, 3000);
            });
        }
        
        // Animar elementos do footer ao entrar na viewport
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-slide-up');
                }
            });
        }, observerOptions);
        
        // Observar elementos do footer
        document.querySelectorAll('.alphadelta-footer > .container > *').forEach(el => {
            observer.observe(el);
        });
    });
    
    // Animações CSS adicionais
    const style = document.createElement('style');
    style.textContent = `
        /* Animações */
        @keyframes fade-in {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slide-up {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in {
            animation: fade-in 0.3s ease forwards;
        }
        
        .animate-slide-up {
            animation: slide-up 0.6s ease forwards;
        }
        
        /* Estilos específicos do footer */
        .social-icon-footer {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            color: white;
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }
        
        .social-icon-footer:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }
        
        .footer-link {
            transition: all 0.3s ease;
        }
        
        /* Efeito de brilho nos botões */
        .bg-gradient-to-r.from-green-500.to-green-600 {
            position: relative;
            overflow: hidden;
        }
        
        .bg-gradient-to-r.from-green-500.to-green-600::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                to right,
                rgba(255, 255, 255, 0) 0%,
                rgba(255, 255, 255, 0.1) 50%,
                rgba(255, 255, 255, 0) 100%
            );
            transform: rotate(30deg);
            transition: transform 0.6s;
        }
        
        .bg-gradient-to-r.from-green-500.to-green-600:hover::after {
            transform: rotate(30deg) translate(20%, 20%);
        }
        
        /* Responsividade */
        @media (max-width: 768px) {
            .alphadelta-footer {
                padding: 40px 0 20px;
            }
            
            .newsletter-form-simple {
                width: 100%;
            }
            
            .newsletter-form-simple input {
                width: 100%;
            }
        }
    `;
    document.head.appendChild(style);
    </script>
</body>
</html>