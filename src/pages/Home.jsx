// Home.jsx - Atualizado com Header e Footer
import { FaRobot, FaCode, FaPlug, FaArrowRight, FaChartLine, FaShieldAlt, FaRocket, FaUsers, FaLightbulb, FaCheckCircle,FaWhatsapp } from 'react-icons/fa';
import Header from '../components/Header';
import Footer from '../components/Footer';

const Home = () => {
  const features = [
    {
      icon: <FaChartLine />,
      title: "Performance",
      description: "Sistemas otimizados para alta performance e escalabilidade"
    },
    {
      icon: <FaShieldAlt />,
      title: "Segurança",
      description: "Proteção de dados e compliance com as principais normas"
    },
    {
      icon: <FaRocket />,
      title: "Inovação",
      description: "Soluções com as tecnologias mais recentes do mercado"
    },
    {
      icon: <FaUsers />,
      title: "Suporte",
      description: "Equipe especializada disponível para suporte técnico"
    }
  ];

  const projects = [
    {
      title: "Sistema de Gestão Empresarial",
      category: "ERP + IA",
      description: "Plataforma completa com análise preditiva integrada"
    },
    {
      title: "Integração de Marketplaces",
      category: "APIs + Cloud",
      description: "Sincronização em tempo real entre múltiplas plataformas"
    },
    {
      title: "Chatbot Inteligente",
      category: "IA Conversacional",
      description: "Atendimento automatizado com processamento de linguagem natural"
    }
  ];

  return (
    <div className="min-h-screen bg-gradient-to-b from-white to-gray-50">
      <Header />
      
      <main>
        {/* Hero Section */}
        <section id="home" className="relative overflow-hidden">
          {/* Background Gradient */}
          <div className="absolute inset-0 bg-gradient-to-br from-orange-500/5 via-transparent to-blue-500/5"></div>
          
          <div className="container mx-auto px-6 py-20 md:py-32 relative">
            <div className="max-w-4xl mx-auto text-center">
              <div className="inline-flex items-center space-x-2 bg-gradient-to-r from-orange-500/10 to-blue-500/10 px-4 py-2 rounded-full mb-6 border border-orange-500/20">
                <span className="w-2 h-2 bg-orange-500 rounded-full animate-pulse"></span>
                <span className="text-orange-600 font-medium">Transformação Digital com IA</span>
              </div>
              
              <h1 className="text-4xl md:text-6xl font-bold mb-6 leading-tight">
                Desenvolvimento de sistemas e 
                <span className="block text-transparent bg-clip-text bg-gradient-to-r from-orange-600 to-blue-600">
                  integração de plataformas com IA
                </span>
              </h1>
              
              <p className="text-xl text-gray-600 mb-10 max-w-3xl mx-auto leading-relaxed">
                Criamos soluções digitais sob medida para automatizar processos, 
                integrar sistemas e gerar resultados reais para seu negócio.
              </p>
              
              <div className="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <button className="group bg-gradient-to-r from-orange-600 to-blue-500 hover:from-orange-700 hover:to-blue-600 text-white font-semibold py-4 px-8 rounded-xl text-lg transition-all duration-300 transform hover:scale-105 hover:shadow-2xl hover:shadow-orange-500/30 flex items-center gap-3">
                  Falar com um especialista
                  <FaArrowRight className="group-hover:translate-x-2 transition-transform" />
                </button>
                
                <button className="group border-2 border-orange-500 text-orange-600 hover:bg-orange-50 font-semibold py-4 px-8 rounded-xl text-lg transition-all duration-300">
                  Ver Portfólio
                </button>
              </div>
              
              {/* Trust Indicators */}
              <div className="mt-20 grid grid-cols-2 md:grid-cols-4 gap-8 pt-8 border-t border-gray-200">
                <div className="text-center">
                  <div className="text-3xl font-bold bg-gradient-to-r from-orange-600 to-blue-600 bg-clip-text text-transparent">+50</div>
                  <div className="text-gray-600 text-sm">Projetos Entregues</div>
                </div>
                <div className="text-center">
                  <div className="text-3xl font-bold bg-gradient-to-r from-orange-600 to-blue-600 bg-clip-text text-transparent">100%</div>
                  <div className="text-gray-600 text-sm">Satisfação do Cliente</div>
                </div>
                <div className="text-center">
                  <div className="text-3xl font-bold bg-gradient-to-r from-orange-600 to-blue-600 bg-clip-text text-transparent">+5</div>
                  <div className="text-gray-600 text-sm">Anos de Experiência</div>
                </div>
                <div className="text-center">
                  <div className="text-3xl font-bold bg-gradient-to-r from-orange-600 to-blue-600 bg-clip-text text-transparent">24/7</div>
                  <div className="text-gray-600 text-sm">Suporte Especializado</div>
                </div>
              </div>
            </div>
          </div>
        </section>

        {/* Services Section */}
        <section id="solutions" className="py-20 bg-gradient-to-b from-white to-gray-50">
          <div className="container mx-auto px-6">
            <div className="text-center mb-16">
              <h2 className="text-3xl md:text-4xl font-bold mb-4 text-gray-900">Nossas Especialidades</h2>
              <p className="text-gray-600 max-w-2xl mx-auto">
                Soluções completas em tecnologia e inteligência artificial para impulsionar seu negócio
              </p>
            </div>
            
            <div className="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
              {/* Card 1 */}
              <div className="bg-white border border-gray-200 rounded-2xl p-8 hover:border-orange-500/50 transition-all duration-300 hover:transform hover:-translate-y-2 shadow-lg hover:shadow-xl">
                <div className="w-16 h-16 bg-gradient-to-br from-orange-500/20 to-orange-500/10 rounded-xl flex items-center justify-center mb-6 border border-orange-500/30">
                  <FaCode className="text-3xl text-orange-600" />
                </div>
                <h3 className="text-2xl font-bold mb-4 text-gray-900">Desenvolvimento de Sistemas</h3>
                <p className="text-gray-600 leading-relaxed mb-6">
                  Sistemas web personalizados para empresas e instituições, 
                  desenvolvidos com as melhores práticas de engenharia de software.
                </p>
                <ul className="space-y-2">
                  <li className="flex items-center text-gray-600">
                    <FaCheckCircle className="text-green-500 mr-2" />
                    Sistemas sob medida
                  </li>
                  <li className="flex items-center text-gray-600">
                    <FaCheckCircle className="text-green-500 mr-2" />
                    Aplicações web/mobile
                  </li>
                  <li className="flex items-center text-gray-600">
                    <FaCheckCircle className="text-green-500 mr-2" />
                    Manutenção e evolução
                  </li>
                </ul>
              </div>
              
              {/* Card 2 */}
              <div className="bg-white border border-gray-200 rounded-2xl p-8 hover:border-blue-500/50 transition-all duration-300 hover:transform hover:-translate-y-2 shadow-lg hover:shadow-xl">
                <div className="w-16 h-16 bg-gradient-to-br from-blue-500/20 to-blue-500/10 rounded-xl flex items-center justify-center mb-6 border border-blue-500/30">
                  <FaPlug className="text-3xl text-blue-600" />
                </div>
                <h3 className="text-2xl font-bold mb-4 text-gray-900">Integração de Plataformas</h3>
                <p className="text-gray-600 leading-relaxed mb-6">
                  Integração entre sistemas, APIs, bancos de dados e serviços externos 
                  para criar ecossistemas tecnológicos unificados.
                </p>
                <ul className="space-y-2">
                  <li className="flex items-center text-gray-600">
                    <FaCheckCircle className="text-green-500 mr-2" />
                    APIs e Web Services
                  </li>
                  <li className="flex items-center text-gray-600">
                    <FaCheckCircle className="text-green-500 mr-2" />
                    Middleware personalizado
                  </li>
                  <li className="flex items-center text-gray-600">
                    <FaCheckCircle className="text-green-500 mr-2" />
                    Migração de dados
                  </li>
                </ul>
              </div>
              
              {/* Card 3 */}
              <div className="bg-white border border-gray-200 rounded-2xl p-8 hover:border-purple-500/50 transition-all duration-300 hover:transform hover:-translate-y-2 shadow-lg hover:shadow-xl">
                <div className="w-16 h-16 bg-gradient-to-br from-purple-500/20 to-purple-500/10 rounded-xl flex items-center justify-center mb-6 border border-purple-500/30">
                  <FaRobot className="text-3xl text-purple-600" />
                </div>
                <h3 className="text-2xl font-bold mb-4 text-gray-900">Soluções com IA</h3>
                <p className="text-gray-600 leading-relaxed mb-6">
                  Automação, análise inteligente de dados e aplicações com Inteligência Artificial 
                  para tomada de decisões estratégicas.
                </p>
                <ul className="space-y-2">
                  <li className="flex items-center text-gray-600">
                    <FaCheckCircle className="text-green-500 mr-2" />
                    Machine Learning
                  </li>
                  <li className="flex items-center text-gray-600">
                    <FaCheckCircle className="text-green-500 mr-2" />
                    Processamento de dados
                  </li>
                  <li className="flex items-center text-gray-600">
                    <FaCheckCircle className="text-green-500 mr-2" />
                    Automação inteligente
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </section>

        {/* Features Section */}
        <section className="py-20 bg-gradient-to-r from-orange-50 to-blue-50">
          <div className="container mx-auto px-6">
            <div className="grid md:grid-cols-2 gap-12 items-center">
              <div>
                <h2 className="text-3xl md:text-4xl font-bold mb-6 text-gray-900">
                  Por que escolher a <span className="text-orange-600">Alpha</span>
                  <span className="text-blue-600">Delta</span>?
                </h2>
                <p className="text-gray-600 mb-8">
                  Combinamos expertise técnica com abordagem centrada no cliente para 
                  entregar soluções que realmente fazem a diferença.
                </p>
                
                <div className="space-y-6">
                  {features.map((feature, index) => (
                    <div key={index} className="flex items-start space-x-4">
                      <div className="flex-shrink-0 w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-lg">
                        <div className="text-orange-600 text-xl">
                          {feature.icon}
                        </div>
                      </div>
                      <div>
                        <h4 className="font-bold text-gray-900 mb-1">{feature.title}</h4>
                        <p className="text-gray-600">{feature.description}</p>
                      </div>
                    </div>
                  ))}
                </div>
              </div>
              
              <div className="relative">
                <div className="bg-white rounded-2xl p-8 shadow-2xl">
                  <div className="aspect-video bg-gradient-to-br from-orange-500/10 to-blue-500/10 rounded-xl mb-6 flex items-center justify-center">
                    <FaLightbulb className="text-6xl text-orange-500/30" />
                  </div>
                  <h3 className="text-2xl font-bold mb-4 text-gray-900">Metodologia Comprovada</h3>
                  <p className="text-gray-600 mb-6">
                    Utilizamos metodologias ágeis e frameworks estabelecidos para 
                    garantir qualidade, prazo e orçamento.
                  </p>
                  <div className="grid grid-cols-3 gap-4">
                    <div className="text-center p-4 bg-orange-50 rounded-lg">
                      <div className="text-2xl font-bold text-orange-600">1</div>
                      <div className="text-sm text-gray-600">Análise</div>
                    </div>
                    <div className="text-center p-4 bg-blue-50 rounded-lg">
                      <div className="text-2xl font-bold text-blue-600">2</div>
                      <div className="text-sm text-gray-600">Desenvolvimento</div>
                    </div>
                    <div className="text-center p-4 bg-green-50 rounded-lg">
                      <div className="text-2xl font-bold text-green-600">3</div>
                      <div className="text-sm text-gray-600">Entrega</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        {/* Differential Section */}
        <section id="about" className="py-20">
          <div className="container mx-auto px-6">
            <div className="max-w-4xl mx-auto">
              <div className="bg-gradient-to-r from-orange-500/10 to-blue-500/10 border border-orange-500/20 rounded-3xl p-10 md:p-14">
                <div className="text-center mb-8">
                  <div className="inline-block px-4 py-2 mb-4 bg-gradient-to-r from-orange-500/20 to-blue-500/20 rounded-full">
                    <span className="bg-gradient-to-r from-orange-600 to-blue-600 bg-clip-text text-transparent font-bold">
                      Diferencial Competitivo
                    </span>
                  </div>
                  <h2 className="text-3xl md:text-4xl font-bold mb-6 text-gray-900">
                    Nossa Abordagem Tecnológica
                  </h2>
                </div>
                
                <p className="text-xl text-center text-gray-700 leading-relaxed mb-10">
                  Atuamos no desenvolvimento de soluções tecnológicas modernas, 
                  unindo engenharia de software e inteligência artificial para 
                  resolver problemas reais de forma <span className="font-bold text-orange-600">eficiente e escalável</span>.
                </p>
                
                <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
                  <div className="text-center p-6 bg-white rounded-2xl shadow-lg">
                    <div className="text-4xl font-bold text-orange-600 mb-4">01</div>
                    <h4 className="font-bold text-gray-900 mb-2">Estratégia</h4>
                    <p className="text-gray-600">Definimos a melhor abordagem para cada desafio</p>
                  </div>
                  <div className="text-center p-6 bg-white rounded-2xl shadow-lg">
                    <div className="text-4xl font-bold text-blue-600 mb-4">02</div>
                    <h4 className="font-bold text-gray-900 mb-2">Execução</h4>
                    <p className="text-gray-600">Desenvolvemos com qualidade e agilidade</p>
                  </div>
                  <div className="text-center p-6 bg-white rounded-2xl shadow-lg">
                    <div className="text-4xl font-bold text-purple-600 mb-4">03</div>
                    <h4 className="font-bold text-gray-900 mb-2">Evolução</h4>
                    <p className="text-gray-600">Acompanhamos e melhoramos continuamente</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        {/* CTA Section */}
        <section id="contact" className="py-20">
          <div className="container mx-auto px-6">
            <div className="max-w-4xl mx-auto text-center">
              <div className="bg-gradient-to-r from-orange-500/10 to-blue-500/10 rounded-3xl p-10 md:p-14 border border-orange-500/30">
                <h2 className="text-3xl md:text-4xl font-bold mb-6 text-gray-900">
                  Pronto para transformar seu processo com tecnologia e IA?
                </h2>
                <p className="text-xl text-gray-600 mb-10 max-w-2xl mx-auto">
                  Vamos conversar sobre como podemos otimizar sua operação com soluções inteligentes.
                </p>
                
                <div className="flex flex-col sm:flex-row gap-4 justify-center">
                  <a 
                    href="https://wa.me/5511999999999?text=Olá! Gostaria de conversar sobre soluções em sistemas e IA"
                    target="_blank"
                    rel="noopener noreferrer"
                    className="inline-flex items-center justify-center gap-3 bg-gradient-to-r from-green-600 to-green-500 hover:from-green-700 hover:to-green-600 text-white font-semibold py-5 px-10 rounded-xl text-lg transition-all duration-300 transform hover:scale-105 hover:shadow-2xl hover:shadow-green-500/30"
                  >
                    <FaWhatsapp className="text-2xl" />
                    Entrar em contato via WhatsApp
                  </a>
                  
                  <button className="group border-2 border-orange-500 text-orange-600 hover:bg-orange-50 font-semibold py-5 px-10 rounded-xl text-lg transition-all duration-300">
                    Agendar uma Reunião
                  </button>
                </div>
                
                <p className="text-gray-500 text-sm mt-6">
                  Resposta garantida em até 1 hora útil • Primeira consulta gratuita
                </p>
              </div>
            </div>
          </div>
        </section>
      </main>

      <Footer />
    </div>
  );
};

export default Home;