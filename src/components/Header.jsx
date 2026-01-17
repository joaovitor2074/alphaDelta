// Header.jsx
import { FaWhatsapp, FaEnvelope, FaPhone, FaBars, FaTimes } from 'react-icons/fa';
import { useState } from 'react';

const Header = () => {
  const [isMenuOpen, setIsMenuOpen] = useState(false);

  const navItems = [
    { label: 'Home', href: '#home' },
    { label: 'Soluções', href: '#solutions' },
    { label: 'Sobre', href: '#about' },
    { label: 'Contato', href: '#contact' },
  ];

  return (
    <>
      {/* Top Bar */}
      <div className="bg-gradient-to-r from-orange-600 to-blue-500 text-white py-2 px-6">
        <div className="container mx-auto flex flex-col md:flex-row justify-between items-center">
          <div className="flex items-center space-x-4 mb-2 md:mb-0">
            <div className="flex items-center space-x-2">
              <FaPhone className="text-xs" />
              <span className="text-sm">(11) 99999-9999</span>
            </div>
            <div className="hidden md:flex items-center space-x-2">
              <FaEnvelope className="text-xs" />
              <span className="text-sm">contato@alphadelta.com</span>
            </div>
          </div>
          <a 
            href="https://wa.me/5511999999999"
            target="_blank"
            rel="noopener noreferrer"
            className="bg-white/20 hover:bg-white/30 px-4 py-1 rounded-full text-sm flex items-center space-x-2 transition-all"
          >
            <FaWhatsapp />
            <span>Fale Conosco</span>
          </a>
        </div>
      </div>

      {/* Main Header */}
      <header className="sticky top-0 z-50 bg-white/95 backdrop-blur-md shadow-lg">
        <div className="container mx-auto px-6 py-4">
          <div className="flex items-center justify-between">
            {/* Logo */}
            <div className="flex items-center space-x-4">
              <div className="flex items-center space-x-3">
                <img 
                  src="/Alpha_delta_2.png" 
                  alt="Alpha Delta" 
                  className="h-12 w-auto"
                  onError={(e) => {
                    e.target.onerror = null;
                    e.target.src = "https://via.placeholder.com/150x60/FF6B00/ffffff?text=Alpha+Delta";
                  }}
                />
                <div className="hidden md:block">
                  <div className="text-2xl font-bold">
                    <span className="text-orange-600">Alpha</span>
                    <span className="text-blue-600">Delta</span>
                  </div>
                  <div className="text-xs text-gray-600">Sistemas Inteligentes & IA</div>
                </div>
              </div>
            </div>

            {/* Desktop Navigation */}
            <nav className="hidden md:flex items-center space-x-8">
              {navItems.map((item) => (
                <a
                  key={item.label}
                  href={item.href}
                  className="text-gray-700 hover:text-orange-600 font-medium transition-colors relative group"
                >
                  {item.label}
                  <span className="absolute -bottom-1 left-0 w-0 h-0.5 bg-orange-600 group-hover:w-full transition-all duration-300"></span>
                </a>
              ))}
              <button className="bg-gradient-to-r from-orange-600 to-blue-500 hover:from-orange-700 hover:to-blue-600 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                Solicitar Orçamento
              </button>
            </nav>

            {/* Mobile Menu Button */}
            <button 
              className="md:hidden text-gray-700"
              onClick={() => setIsMenuOpen(!isMenuOpen)}
            >
              {isMenuOpen ? <FaTimes size={24} /> : <FaBars size={24} />}
            </button>
          </div>

          {/* Mobile Menu */}
          {isMenuOpen && (
            <div className="md:hidden mt-4 pb-4">
              <div className="flex flex-col space-y-4">
                {navItems.map((item) => (
                  <a
                    key={item.label}
                    href={item.href}
                    className="text-gray-700 hover:text-orange-600 font-medium py-2 border-b border-gray-100"
                    onClick={() => setIsMenuOpen(false)}
                  >
                    {item.label}
                  </a>
                ))}
                <button className="bg-gradient-to-r from-orange-600 to-blue-500 text-white font-semibold py-3 px-6 rounded-xl mt-2">
                  Solicitar Orçamento
                </button>
              </div>
            </div>
          )}
        </div>
      </header>
    </>
  );
};

export default Header;