// Footer.jsx
import { FaWhatsapp, FaEnvelope, FaPhone, FaMapMarkerAlt, FaLinkedin, FaInstagram, FaFacebook, FaGithub } from 'react-icons/fa';

const Footer = () => {
  const currentYear = new Date().getFullYear();

  const services = [
    'Desenvolvimento de Sistemas',
    'Integração de Plataformas',
    'Soluções com IA',
    'Consultoria em TI',
    'Manutenção de Sistemas'
  ];

  const quickLinks = [
    'Sobre Nós',
    'Portfólio',
    'Blog',
    'Carreiras',
    'Política de Privacidade'
  ];

  return (
    <footer className="bg-gradient-to-b from-gray-900 to-gray-950 text-white pt-16 pb-8">
      <div className="container mx-auto px-6">
        {/* Main Footer Content */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
          {/* Company Info */}
          <div className="lg:col-span-2">
            <div className="flex items-center space-x-4 mb-6">
              <img 
                src="/Alpha_delta_2.png" 
                alt="Alpha Delta" 
                className="h-16 w-auto"
                onError={(e) => {
                  e.target.onerror = null;
                  e.target.src = "https://via.placeholder.com/200x80/FF6B00/ffffff?text=Alpha+Delta";
                }}
              />
              <div>
                <div className="text-3xl font-bold">
                  <span className="text-orange-500">Alpha</span>
                  <span className="text-blue-400">Delta</span>
                </div>
                <div className="text-gray-400">Tecnologia & Inovação</div>
              </div>
            </div>
            <p className="text-gray-400 mb-6 max-w-lg">
              Especialistas em desenvolvimento de sistemas e soluções com Inteligência Artificial. 
              Transformamos desafios complexos em soluções tecnológicas eficientes e escaláveis.
            </p>
            <div className="flex space-x-4">
              <a href="#" className="text-gray-400 hover:text-blue-400 transition-colors">
                <FaLinkedin size={20} />
              </a>
              <a href="#" className="text-gray-400 hover:text-pink-500 transition-colors">
                <FaInstagram size={20} />
              </a>
              <a href="#" className="text-gray-400 hover:text-blue-600 transition-colors">
                <FaFacebook size={20} />
              </a>
              <a href="#" className="text-gray-400 hover:text-gray-300 transition-colors">
                <FaGithub size={20} />
              </a>
            </div>
          </div>

          {/* Services */}
          <div>
            <h3 className="text-xl font-bold mb-6 text-orange-500">Nossos Serviços</h3>
            <ul className="space-y-3">
              {services.map((service, index) => (
                <li key={index}>
                  <a href="#" className="text-gray-400 hover:text-blue-400 transition-colors flex items-center">
                    <span className="w-2 h-2 bg-blue-500 rounded-full mr-3"></span>
                    {service}
                  </a>
                </li>
              ))}
            </ul>
          </div>

          {/* Contact Info */}
          <div>
            <h3 className="text-xl font-bold mb-6 text-blue-400">Entre em Contato</h3>
            <ul className="space-y-4">
              <li className="flex items-start space-x-3">
                <FaMapMarkerAlt className="text-orange-500 mt-1" />
                <span className="text-gray-400">Av. Paulista, 1000<br />São Paulo - SP, 01310-100</span>
              </li>
              <li className="flex items-center space-x-3">
                <FaPhone className="text-orange-500" />
                <span className="text-gray-400">(11) 99999-9999</span>
              </li>
              <li className="flex items-center space-x-3">
                <FaEnvelope className="text-orange-500" />
                <span className="text-gray-400">contato@alphadelta.com</span>
              </li>
              <li className="pt-4">
                <a 
                  href="https://wa.me/5511999999999"
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-flex items-center space-x-2 bg-gradient-to-r from-green-600 to-green-500 hover:from-green-700 hover:to-green-600 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300"
                >
                  <FaWhatsapp />
                  <span>WhatsApp</span>
                </a>
              </li>
            </ul>
          </div>
        </div>

        {/* Newsletter */}
        <div className="bg-gradient-to-r from-orange-500/10 to-blue-500/10 border border-orange-500/20 rounded-2xl p-8 mb-12">
          <div className="flex flex-col md:flex-row items-center justify-between">
            <div className="mb-6 md:mb-0">
              <h3 className="text-2xl font-bold mb-2">Fique por Dentro</h3>
              <p className="text-gray-400">Receba novidades sobre tecnologia e IA</p>
            </div>
            <form className="flex flex-col sm:flex-row gap-4 w-full md:w-auto">
              <input
                type="email"
                placeholder="Seu melhor e-mail"
                className="px-6 py-3 rounded-xl bg-gray-800 border border-gray-700 text-white placeholder-gray-500 focus:outline-none focus:border-orange-500 flex-grow"
              />
              <button
                type="submit"
                className="bg-gradient-to-r from-orange-600 to-blue-500 hover:from-orange-700 hover:to-blue-600 text-white font-semibold py-3 px-8 rounded-xl transition-all duration-300 whitespace-nowrap"
              >
                Inscrever
              </button>
            </form>
          </div>
        </div>

        {/* Bottom Bar */}
        <div className="border-t border-gray-800 pt-8">
          <div className="flex flex-col md:flex-row justify-between items-center">
            <div className="text-gray-500 text-sm mb-4 md:mb-0">
              &copy; {currentYear} AlphaDelta. Todos os direitos reservados.
            </div>
            <div className="flex flex-wrap gap-6 text-sm">
              <a href="#" className="text-gray-400 hover:text-orange-500 transition-colors">
                Termos de Uso
              </a>
              <a href="#" className="text-gray-400 hover:text-orange-500 transition-colors">
                Política de Privacidade
              </a>
              <a href="#" className="text-gray-400 hover:text-orange-500 transition-colors">
                Cookies
              </a>
              <a href="#" className="text-gray-400 hover:text-orange-500 transition-colors">
                Mapa do Site
              </a>
            </div>
          </div>
        </div>

        {/* Tech Badges */}
        <div className="mt-8 flex flex-wrap justify-center gap-6 opacity-50">
          <div className="text-xs px-3 py-1 bg-gray-800 rounded-full">React</div>
          <div className="text-xs px-3 py-1 bg-gray-800 rounded-full">Node.js</div>
          <div className="text-xs px-3 py-1 bg-gray-800 rounded-full">Python</div>
          <div className="text-xs px-3 py-1 bg-gray-800 rounded-full">AI/ML</div>
          <div className="text-xs px-3 py-1 bg-gray-800 rounded-full">Cloud</div>
          <div className="text-xs px-3 py-1 bg-gray-800 rounded-full">DevOps</div>
        </div>
      </div>
    </footer>
  );
};

export default Footer;