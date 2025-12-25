import React, { useState, useEffect } from 'react';
import { Link, useParams, useNavigate } from 'react-router-dom';
import { mascotasService } from '../../services/mascotasService';
import { useAuth } from '../../context/AuthContext';

const MascotaDetalleAdoptante = () => {
  const { id } = useParams();
  const navigate = useNavigate();
  const { user } = useAuth();
  const [mascota, setMascota] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  const [imageError, setImageError] = useState(false);

  useEffect(() => {
    loadMascotaDetalle();
  }, [id]);

  const loadMascotaDetalle = async () => {
    try {
      setLoading(true);
      setError(null);
      setImageError(false); // Resetear error de imagen al cargar nueva mascota
      
      const response = await mascotasService.getForAdoptante(id);
      setMascota(response.data);
      
    } catch (err) {
      console.error('❌ Error cargando detalle de mascota:', err);
      setError(err.response?.data?.message || 'Error al cargar la información de la mascota');
    } finally {
      setLoading(false);
    }
  };

  const handleImageError = () => {
    console.log('❌ Error cargando imagen, mostrando placeholder');
    setImageError(true);
  };

  const getEstadoSaludInfo = (estado) => {
    switch (estado) {
      case 'sano':
        return { 
          texto: '✅ Saludable', 
          clase: 'bg-green-100 text-green-800 border border-green-200',
          icono: '💚'
        };
      case 'en_tratamiento':
        return { 
          texto: '💊 En tratamiento', 
          clase: 'bg-yellow-100 text-yellow-800 border border-yellow-200',
          icono: '💊'
        };
      case 'necesita_cuidado_especial':
        return { 
          texto: '🏥 Necesita cuidado especial', 
          clase: 'bg-red-100 text-red-800 border border-red-200',
          icono: '🏥'
        };
      default:
        return { 
          texto: 'ℹ️ Sin información', 
          clase: 'bg-gray-100 text-gray-800 border border-gray-200',
          icono: 'ℹ️'
        };
    }
  };

  const getEstadoAdopcionInfo = (estado) => {
    switch (estado) {
      case 'disponible':
        return { 
          texto: 'Disponible para adopción', 
          clase: 'bg-green-500 text-white',
          icono: '🏠'
        };
      case 'en_proceso':
        return { 
          texto: 'En proceso de adopción', 
          clase: 'bg-yellow-500 text-white',
          icono: '⏳'
        };
      case 'adoptado':
        return { 
          texto: 'Adoptado', 
          clase: 'bg-red-500 text-white',
          icono: '❤️'
        };
      default:
        return { 
          texto: 'No disponible', 
          clase: 'bg-gray-500 text-white',
          icono: '❓'
        };
    }
  };

  const getTipoUbicacionTexto = (tipo) => {
    const tipos = {
      'cuarentena': 'Área de Cuarentena',
      'adopcion': 'Área de Adopción',
      'enfermeria': 'Enfermería',
      'socializacion': 'Área de Socialización',
      'ejercicio': 'Área de Ejercicio',
      'descanso': 'Área de Descanso',
      'otro': 'Otra Ubicación'
    };
    return tipos[tipo] || tipo;
  };

  const formatFecha = (fecha) => {
    return new Date(fecha).toLocaleDateString('es-ES', {
      year: 'numeric',
      month: 'long',
      day: 'numeric'
    });
  };

  if (loading) {
    return (
      <div className="min-h-screen bg-gray-50 py-8">
        <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center py-12">
            <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mx-auto"></div>
            <p className="text-gray-600 mt-4">Cargando información de la mascota...</p>
          </div>
        </div>
      </div>
    );
  }

  // Verificar si el usuario está autenticado
  if (!user) {
    return (
      <div className="min-h-screen bg-gray-50 py-8">
        <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="bg-blue-50 border border-blue-200 rounded-lg p-8 text-center">
            <div className="text-blue-500 text-5xl mb-4">🔐</div>
            <h2 className="text-2xl font-semibold text-blue-900 mb-3">Se requiere autenticación</h2>
            <p className="text-blue-700 mb-6 text-lg">
              Debes iniciar sesión para ver los detalles completos de las mascotas disponibles para adopción.
            </p>
            <div className="space-x-4 flex justify-center">
              <Link
                to="/login"
                className="bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 font-semibold transition-colors"
              >
                Iniciar Sesión
              </Link>
              <Link
                to="/register"
                className="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 font-semibold transition-colors"
              >
                Crear Cuenta
              </Link>
              <Link
                to="/mascotas/disponibles"
                className="bg-gray-600 text-white px-8 py-3 rounded-lg hover:bg-gray-700 font-semibold transition-colors"
              >
                Volver
              </Link>
            </div>
          </div>
        </div>
      </div>
    );
  }

  if (error || !mascota) {
    return (
      <div className="min-h-screen bg-gray-50 py-8">
        <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="bg-red-50 border border-red-200 rounded-lg p-6 text-center">
            <div className="text-red-500 text-4xl mb-4">😔</div>
            <h2 className="text-xl font-semibold text-red-800 mb-2">Error al cargar mascota</h2>
            <p className="text-red-600 mb-4">{error || 'Mascota no encontrada'}</p>
            <div className="space-x-4">
              <button
                onClick={loadMascotaDetalle}
                className="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700"
              >
                Reintentar
              </button>
              <Link
                to="/mascotas/disponibles/"
                className="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
              >
                Volver a mascotas
              </Link>
            </div>
          </div>
        </div>
      </div>
    );
  }

  const estadoSaludInfo = getEstadoSaludInfo(mascota.info_salud.estado);
  const estadoAdopcionInfo = getEstadoAdopcionInfo(mascota.estado_adopcion);

  // Determinar qué mostrar en la imagen
  const mostrarImagen = mascota.mascota.foto && !imageError;
  const mostrarPlaceholder = !mascota.mascota.foto || imageError;

  return (
    <div className="min-h-screen bg-gray-50 py-8">
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Breadcrumb */}
        <nav className="mb-8">
          <Link 
            to="/mascotas/disponibles" 
            className="inline-flex items-center text-blue-600 hover:text-blue-800 transition-colors"
          >
            <svg className="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 19l-7-7 7-7" />
            </svg>
            Volver a mascotas disponibles
          </Link>
        </nav>

        {/* Tarjeta principal */}
        <div className="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
          {/* Header con imagen - SOLUCIÓN APLICADA */}
          <div className="relative h-72 md:h-96 bg-gray-200 flex items-center justify-center overflow-hidden">
            {/* Mostrar imagen solo si existe y no hay error - VERSIÓN CORREGIDA */}
            {mostrarImagen && (
              <img
                src={mascota.mascota.foto}
                alt={mascota.mascota.nombre}
                className="max-w-full max-h-full object-contain"
                onError={handleImageError}
              />
            )}
            
            {/* Mostrar placeholder solo si no hay imagen o hay error */}
            {mostrarPlaceholder && (
              <div className="w-full h-full bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center">
                <span className="text-8xl text-gray-400">
                  {mascota.mascota.tipo === 'perro' ? '🐕' : 
                   mascota.mascota.tipo === 'gato' ? '🐈' : 
                   mascota.mascota.tipo === 'ave' ? '🐦' : '🐾'}
                </span>
              </div>
            )}
            
            {/* Badges superpuestos */}
            <div className="absolute top-4 left-4 space-y-2">
              <span className={`inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold ${estadoAdopcionInfo.clase} shadow-md`}>
                <span className="mr-2">{estadoAdopcionInfo.icono}</span>
                {estadoAdopcionInfo.texto}
              </span>
              <span className={`inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold ${estadoSaludInfo.clase} shadow-md`}>
                <span className="mr-2">{estadoSaludInfo.icono}</span>
                {estadoSaludInfo.texto}
              </span>
              {mascota.mascota.chip && (
                <span className="inline-flex items-center bg-blue-500 text-white px-4 py-2 rounded-full text-sm font-semibold shadow-md">
                  <span className="mr-2">🏷️</span>
                  Con Chip
                </span>
              )}
            </div>
          </div>

          {/* El resto del contenido se mantiene igual */}
          <div className="p-6 md:p-8">
            {/* Información básica en grid */}
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
              {/* Columna 1: Información principal */}
              <div className="lg:col-span-2">
                <h1 className="text-4xl font-bold text-gray-900 mb-4">
                  {mascota.mascota.nombre}
                </h1>
                
                <div className="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                  <div className="bg-gray-50 rounded-lg p-4">
                    <div className="flex justify-between items-center mb-2">
                      <span className="text-gray-600 font-medium">Tipo:</span>
                      <span className="text-gray-900 font-semibold capitalize">
                        {mascota.mascota.tipo}
                      </span>
                    </div>
                    <div className="flex justify-between items-center mb-2">
                      <span className="text-gray-600 font-medium">Raza:</span>
                      <span className="text-gray-900 font-semibold">{mascota.mascota.raza}</span>
                    </div>
                    <div className="flex justify-between items-center">
                      <span className="text-gray-600 font-medium">Género:</span>
                      <span className="text-gray-900 font-semibold capitalize">
                        {mascota.mascota.genero}
                      </span>
                    </div>
                  </div>

                  <div className="bg-gray-50 rounded-lg p-4">
                    <div className="flex justify-between items-center mb-2">
                      <span className="text-gray-600 font-medium">Edad estimada:</span>
                      <span className="text-gray-900 font-semibold">
                        {mascota.mascota.edad_estimada || 'No especificada'}
                      </span>
                    </div>
                    <div className="flex justify-between items-center mb-2">
                      <span className="text-gray-600 font-medium">Fecha de ingreso:</span>
                      <span className="text-gray-900 font-semibold">
                        {mascota.mascota.fecha_ingreso ? formatFecha(mascota.mascota.fecha_ingreso) : 'No especificada'}
                      </span>
                    </div>
                    
                  </div>
                </div>

                {/* Descripción y carácter */}
                {(mascota.mascota.descripcion || mascota.mascota.caracter) && (
                  <div className="space-y-4">
                    {mascota.mascota.descripcion && (
                      <div>
                        <h3 className="text-xl font-semibold text-gray-900 mb-3">📖 Sobre {mascota.mascota.nombre}</h3>
                        <p className="text-gray-600 leading-relaxed text-lg">
                          {mascota.mascota.descripcion}
                        </p>
                      </div>
                    )}
                    {mascota.mascota.caracter && (
                      <div>
                        <h3 className="text-xl font-semibold text-gray-900 mb-3">😊 Carácter y Personalidad</h3>
                        <p className="text-gray-600 leading-relaxed text-lg">
                          {mascota.mascota.caracter}
                        </p>
                      </div>
                    )}
                  </div>
                )}
              </div>

              {/* Columna 2: Información de ubicación y cuidador */}
              <div className="space-y-6">
                {/* Ubicación */}
                <div className="bg-blue-50 rounded-xl p-6 border border-blue-200">
                  <h3 className="font-semibold text-gray-900 mb-4 flex items-center">
                    <span className="text-xl mr-2">📍</span>
                    Ubicación Actual
                  </h3>
                  {mascota.ubicacion_actual ? (
                    <div className="space-y-3">
                      <p className="text-gray-900 font-bold text-lg">{mascota.ubicacion_actual.nombre}</p>
                      <p className="text-sm text-gray-700 bg-blue-100 px-3 py-1 rounded-full inline-block">
                        {getTipoUbicacionTexto(mascota.ubicacion_actual.tipo)}
                      </p>
                      <p className="text-xs text-gray-600">
                        Desde: {formatFecha(mascota.ubicacion_actual.fecha_ingreso)}
                      </p>
                    </div>
                  ) : (
                    <p className="text-gray-600">Ubicación no especificada</p>
                  )}
                </div>

                {/* Cuidador */}
                <div className="bg-green-50 rounded-xl p-6 border border-green-200">
                  <h3 className="font-semibold text-gray-900 mb-4 flex items-center">
                    <span className="text-xl mr-2">👤</span>
                    Cuidador Responsable
                  </h3>
                  <div className="space-y-2">
                    <p className="text-gray-900 font-bold">{mascota.cuidador.nombre}</p>
                    <p className="text-sm text-gray-700 flex items-center">
                      <span className="mr-2">📧</span>
                      {mascota.cuidador.email}
                    </p>
                    <p className="text-sm text-gray-700 flex items-center">
                      <span className="mr-2">📞</span>
                      {mascota.cuidador.telefono}
                    </p>
                  </div>
                </div>
              </div>
            </div>

            {/* Información de salud */}
            <div className="mb-8">
              <h2 className="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <span className="mr-3">💊</span>
                Estado de Salud
              </h2>
              
              <div className="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-200">
                {/* Resumen principal */}
                <div className="flex flex-col md:flex-row md:items-center justify-between mb-6">
                  <div>
                    <h3 className="font-semibold text-gray-900 text-xl mb-2">
                      {mascota.info_salud.resumen}
                    </h3>
                    {mascota.info_salud.ultima_consulta && (
                      <p className="text-sm text-gray-600">
                        Última consulta: {formatFecha(mascota.info_salud.ultima_consulta)}
                      </p>
                    )}
                    {mascota.info_salud.proxima_consulta && (
                      <p className="text-sm text-blue-600 font-medium">
                        Próxima consulta: {formatFecha(mascota.info_salud.proxima_consulta)}
                      </p>
                    )}
                  </div>
                  <span className={`inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold ${estadoSaludInfo.clase} mt-4 md:mt-0`}>
                    <span className="mr-2 text-lg">{estadoSaludInfo.icono}</span>
                    {estadoSaludInfo.texto}
                  </span>
                </div>

                {/* Cuidados básicos */}
                <div className="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                  <div className={`text-center p-4 rounded-lg border-2 ${
                    mascota.info_salud.vacunado 
                      ? 'bg-green-100 text-green-800 border-green-300' 
                      : 'bg-gray-100 text-gray-600 border-gray-300'
                  }`}>
                    <div className="text-2xl mb-2">💉</div>
                    <div className="font-semibold">
                      {mascota.info_salud.vacunado ? 'Vacunado' : 'Por vacunar'}
                    </div>
                  </div>
                  
                  <div className={`text-center p-4 rounded-lg border-2 ${
                    mascota.info_salud.desparasitado 
                      ? 'bg-green-100 text-green-800 border-green-300' 
                      : 'bg-gray-100 text-gray-600 border-gray-300'
                  }`}>
                    <div className="text-2xl mb-2">🐛</div>
                    <div className="font-semibold">
                      {mascota.info_salud.desparasitado ? 'Desparasitado' : 'Por desparasitar'}
                    </div>
                  </div>
                  
                  <div className={`text-center p-4 rounded-lg border-2 ${
                    mascota.info_salud.esterilizado 
                      ? 'bg-green-100 text-green-800 border-green-300' 
                      : 'bg-gray-100 text-gray-600 border-gray-300'
                  }`}>
                    <div className="text-2xl mb-2">✂️</div>
                    <div className="font-semibold">
                      {mascota.info_salud.esterilizado ? 'Esterilizado' : 'Por esterilizar'}
                    </div>
                  </div>
                </div>

                {/* Datos físicos */}
                {(mascota.info_salud.peso_actual) && (
                  <div className="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    {mascota.info_salud.peso_actual && (
                      <div className="bg-white rounded-lg p-4 border border-gray-200">
                        <div className="flex items-center justify-between">
                          <span className="text-gray-600 font-medium">Peso actual:</span>
                          <span className="text-gray-900 font-bold text-lg">
                            {mascota.info_salud.peso_actual} kg
                          </span>
                        </div>
                      </div>
                    )}
                  </div>
                )}

                {/* Recomendaciones */}
                {mascota.info_salud.recomendaciones && mascota.info_salud.recomendaciones.length > 0 && (
                  <div>
                    <h4 className="font-semibold text-gray-900 mb-3 flex items-center">
                      <span className="mr-2">💡</span>
                      Recomendaciones de cuidado:
                    </h4>
                    <ul className="space-y-2">
                      {mascota.info_salud.recomendaciones.map((recomendacion, index) => (
                        <li key={index} className="flex items-start">
                          <span className="text-green-500 mr-2 mt-1">•</span>
                          <span className="text-gray-700">{recomendacion}</span>
                        </li>
                      ))}
                    </ul>
                  </div>
                )}
              </div>
            </div>

            {/* Acciones */}
            <div className="flex flex-col sm:flex-row gap-4 pt-8 border-t border-gray-200">
              <Link
                to="/mascotas/disponibles"
                className="bg-gray-500 text-white px-8 py-3 rounded-lg hover:bg-gray-600 transition-colors font-semibold text-center flex-1"
              >
                ← Volver a Mascotas
              </Link>
              
              <button 
                onClick={() => window.location.href = `mailto:${mascota.cuidador.email}?subject=Consulta sobre ${mascota.mascota.nombre}`}
                className="border-2 border-blue-600 text-blue-600 px-8 py-3 rounded-lg hover:bg-blue-50 transition-colors font-semibold text-center flex-1"
              >
                📞 Contactar al Cuidador
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default MascotaDetalleAdoptante;