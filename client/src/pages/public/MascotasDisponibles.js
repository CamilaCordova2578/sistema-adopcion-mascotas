import React, { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import { mascotasService } from '../../services/mascotasService';

const MascotasDisponibles = () => {
  const [mascotas, setMascotas] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  const [filters, setFilters] = useState({
    tipo: '',
    genero: ''
  });

  useEffect(() => {
    loadMascotasDisponibles();
  }, [filters]);

  const loadMascotasDisponibles = async () => {
    try {
      setLoading(true);
      setError(null);
      
      console.log('🔍 Cargando mascotas disponibles con filtros:', filters);
      
      const response = await mascotasService.getDisponibles(filters);
      
      console.log('📦 Respuesta completa de la API:', response);
      console.log('🐾 Mascotas recibidas:', response.data.mascotas);
      
      // Acceder correctamente a las mascotas desde la respuesta
      const mascotasData = response.data.mascotas || [];
      
      console.log('✅ Mascotas a mostrar:', mascotasData);
      setMascotas(mascotasData);
      
    } catch (err) {
      console.error('❌ Error cargando mascotas:', err);
      setError(err.response?.data?.message || 'Error al cargar las mascotas disponibles');
    } finally {
      setLoading(false);
    }
  };

  const handleFilterChange = (key, value) => {
    setFilters(prev => ({
      ...prev,
      [key]: value
    }));
  };

  const clearFilters = () => {
    setFilters({
      tipo: '',
      genero: ''
    });
  };

  const formatEstado = (estado) => {
    if (!estado) return 'Disponible';
    const clean = estado.replace(/_/g, ' ');
    return clean.split(' ').map(word => 
      word.charAt(0).toUpperCase() + word.slice(1)
    ).join(' ');
  };

  // Función para determinar el estado de salud basado en la última consulta
  const getEstadoSalud = (mascota) => {
    if (!mascota.ultima_consulta || !mascota.ultima_consulta.diagnostico) {
      return 'sano';
    }

    const diagnostico = mascota.ultima_consulta.diagnostico.toLowerCase();
    const palabrasGrave = ['grave', 'urgente', 'emergencia', 'critico', 'hospitalizacion'];
    const palabrasTratamiento = ['tratamiento', 'medicamento', 'seguimiento', 'control', 'receta'];

    // Verificar estado grave
    for (let palabra of palabrasGrave) {
      if (diagnostico.includes(palabra)) {
        return 'enfermo';
      }
    }

    // Verificar estado en tratamiento
    for (let palabra of palabrasTratamiento) {
      if (diagnostico.includes(palabra)) {
        return 'en_tratamiento';
      }
    }

    return 'sano';
  };

  // Función para determinar el estado de adopción
  const getEstadoAdopcion = (mascota) => {
    // Si tiene solicitudes aprobadas, está adoptado
    const tieneSolicitudAprobada = mascota.solicitudes_adopcion?.some(
      solicitud => solicitud.estado === 'aprobada'
    );
    
    if (tieneSolicitudAprobada) {
      return 'adoptado';
    }

    // Si tiene solicitudes pendientes, está en proceso
    const tieneSolicitudPendiente = mascota.solicitudes_adopcion?.some(
      solicitud => solicitud.estado === 'pendiente'
    );
    
    if (tieneSolicitudPendiente) {
      return 'en_proceso';
    }

    return 'disponible';
  };

  if (loading) {
    return (
      <div className="min-h-screen bg-gray-50 py-8">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center py-12">
            <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mx-auto"></div>
            <p className="text-gray-600 mt-4">Buscando mascotas disponibles...</p>
          </div>
        </div>
      </div>
    );
  }

  if (error) {
    return (
      <div className="min-h-screen bg-gray-50 py-8">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="bg-red-50 border border-red-200 rounded-lg p-6 text-center">
            <h2 className="text-xl font-semibold text-red-800 mb-2">Error al cargar mascotas</h2>
            <p className="text-red-600 mb-4">{error}</p>
            <button
              onClick={loadMascotasDisponibles}
              className="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700"
            >
              Reintentar
            </button>
          </div>
        </div>
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Hero Section */}
      <div className="bg-gradient-to-r from-blue-600 to-purple-700 text-white py-16">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
          <h1 className="text-4xl md:text-5xl font-bold mb-4">
            Encuentra a Tu Compañero Perfecto
          </h1>
          <p className="text-xl text-blue-100 mb-8 max-w-3xl mx-auto">
            Conoce a nuestros amigos que están buscando un hogar lleno de amor y cuidado. 
            Cada mascota tiene una historia única esperando por ti.
          </p>
          <div className="flex justify-center space-x-4">
            <span className="bg-white bg-opacity-20 px-4 py-2 rounded-full text-sm">
              🐕 {mascotas.filter(m => m.tipo === 'perro').length} Perros
            </span>
            <span className="bg-white bg-opacity-20 px-4 py-2 rounded-full text-sm">
              🐈 {mascotas.filter(m => m.tipo === 'gato').length} Gatos
            </span>
            <span className="bg-white bg-opacity-20 px-4 py-2 rounded-full text-sm">
              🐦 {mascotas.filter(m => m.tipo === 'ave').length} Aves
            </span>
          </div>
        </div>
      </div>

      {/* Main Content */}
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {/* Filtros */}
        <div className="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
          <div className="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
            <h2 className="text-2xl font-semibold text-gray-900">
              Nuestras Mascotas Disponibles
              <span className="text-gray-500 text-lg ml-2">({mascotas.length})</span>
            </h2>
            
            <div className="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-4">
              {/* Filtro por tipo */}
              <select
                value={filters.tipo}
                onChange={(e) => handleFilterChange('tipo', e.target.value)}
                className="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              >
                <option value="">Todos los tipos</option>
                <option value="perro">Perros</option>
                <option value="gato">Gatos</option>
                <option value="ave">Aves</option>
                <option value="otro">Otros</option>
              </select>

              {/* Filtro por género */}
              <select
                value={filters.genero}
                onChange={(e) => handleFilterChange('genero', e.target.value)}
                className="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              >
                <option value="">Todos los géneros</option>
                <option value="macho">Macho</option>
                <option value="hembra">Hembra</option>
              </select>

              {(filters.tipo || filters.genero) && (
                <button
                  onClick={clearFilters}
                  className="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition-colors"
                >
                  Limpiar Filtros
                </button>
              )}
            </div>
          </div>
        </div>

        {/* Grid de Mascotas */}
        {mascotas.length === 0 ? (
          <div className="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
            <div className="text-gray-400 text-6xl mb-4">😔</div>
            <h3 className="text-2xl font-semibold text-gray-900 mb-2">
              No hay mascotas disponibles
            </h3>
            <p className="text-gray-600 mb-6">
              {filters.tipo || filters.genero 
                ? 'No encontramos mascotas con los filtros seleccionados.'
                : 'En este momento no hay mascotas disponibles para adopción.'
              }
            </p>
            {(filters.tipo || filters.genero) && (
              <button
                onClick={clearFilters}
                className="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors"
              >
                Ver todas las mascotas
              </button>
            )}
          </div>
        ) : (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            {mascotas.map((mascota) => {
              const estadoAdopcion = getEstadoAdopcion(mascota);
              const estadoSalud = getEstadoSalud(mascota);
              
              return (
                <div key={mascota.id_mascota} className="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                  {/* Imagen de la mascota */}
                  <div className="h-48 bg-gray-200 relative">
                    {mascota.foto ? (
                      <img
                        src={mascota.foto}
                        alt={mascota.nombre}
                        className="w-full h-full object-cover"
                      />
                    ) : (
                      <div className="w-full h-full bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center">
                        <span className="text-4xl text-gray-400">
                          {mascota.tipo === 'perro' ? '🐕' : 
                           mascota.tipo === 'gato' ? '🐈' : 
                           mascota.tipo === 'ave' ? '🐦' : '🐾'}
                        </span>
                      </div>
                    )}
                    
                    {/* Badges */}
                    <div className="absolute top-3 left-3 space-y-1">
                      <span className={`px-2 py-1 rounded-full text-xs font-medium ${
                        estadoAdopcion === 'disponible' 
                          ? 'bg-green-500 text-white'
                          : estadoAdopcion === 'en_proceso'
                          ? 'bg-yellow-500 text-white'
                          : 'bg-red-500 text-white'
                      }`}>
                        {formatEstado(estadoAdopcion)}
                      </span>
                      {mascota.chip && (
                        <span className="bg-blue-500 text-white px-2 py-1 rounded-full text-xs font-medium">
                          Con Chip
                        </span>
                      )}
                    </div>
                  </div>

                  {/* Información de la mascota */}
                  <div className="p-4">
                    <div className="flex justify-between items-start mb-2">
                      <h3 className="text-xl font-semibold text-gray-900">
                        {mascota.nombre}
                      </h3>
                      <span className="text-sm text-gray-500">
                        ID: {mascota.id_mascota}
                      </span>
                    </div>

                    <div className="space-y-2 mb-4">
                      <div className="flex justify-between text-sm">
                        <span className="text-gray-600">Tipo:</span>
                        <span className="text-gray-900 capitalize">{mascota.tipo}</span>
                      </div>
                      <div className="flex justify-between text-sm">
                        <span className="text-gray-600">Raza:</span>
                        <span className="text-gray-900">{mascota.raza}</span>
                      </div>
                      <div className="flex justify-between text-sm">
                        <span className="text-gray-600">Género:</span>
                        <span className="text-gray-900 capitalize">{mascota.genero}</span>
                      </div>
                      <div className="flex justify-between text-sm">
                        <span className="text-gray-600">Cuidador:</span>
                        <span className="text-gray-900">
                          {mascota.cuidador?.persona?.nombre || 'No especificado'}
                        </span>
                      </div>
                    </div>

                    {/* Estado de salud */}
                    {/* Información médica eliminada */}

                    {/* Última consulta */}
                    {/* Información de consultas médicas eliminada */}

                    {/* Acciones */}
                    <div className="flex space-x-2">
                      <Link
                        to={`/mascotas/adoptante/${mascota.id_mascota}`}
                        className="flex-1 bg-blue-600 text-white text-center py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors font-medium"
                      >
                        Conocer más
                      </Link>
                    </div>
                  </div>
                </div>
              );
            })}
          </div>
        )}

        {/* Información adicional */}
        <div className="mt-12 bg-white rounded-lg shadow-sm border border-gray-200 p-8">
          <div className="text-center">
            <h3 className="text-2xl font-semibold text-gray-900 mb-4">
              ¿Interesado en adoptar?
            </h3>
            <p className="text-gray-600 mb-6 max-w-2xl mx-auto">
              La adopción es un compromiso de por vida. Asegúrate de estar preparado para 
              brindar amor, cuidado y un hogar permanente a tu nueva mascota.
            </p>
            <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
              <div className="text-center">
                <div className="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                  <span className="text-blue-600 text-xl">📝</span>
                </div>
                <h4 className="font-semibold text-gray-900 mb-2">Proceso de Adopción</h4>
                <p className="text-sm text-gray-600">
                  Formulario, entrevista y visita al hogar
                </p>
              </div>
              <div className="text-center">
                <div className="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                  <span className="text-green-600 text-xl">🏠</span>
                </div>
                <h4 className="font-semibold text-gray-900 mb-2">Requisitos</h4>
                <p className="text-sm text-gray-600">
                  Hogar adecuado y compromiso de cuidado
                </p>
              </div>
              <div className="text-center">
                <div className="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                  <span className="text-purple-600 text-xl">❤️</span>
                </div>
                <h4 className="font-semibold text-gray-900 mb-2">Seguimiento</h4>
                <p className="text-sm text-gray-600">
                  Acompañamiento post-adopción
                </p>
              </div>
            </div>
            <div className="space-x-4">
              <Link
                to="/register"
                className="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition-colors font-medium"
              >
                Registrarme para Adoptar
              </Link>
              <Link
                to="/login"
                className="border border-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-50 transition-colors font-medium"
              >
                Ya tengo cuenta
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default MascotasDisponibles;