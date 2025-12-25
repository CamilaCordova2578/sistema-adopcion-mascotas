import React, { useState, useEffect } from 'react';
import { useParams, Link, useNavigate } from 'react-router-dom';
import { mascotasService } from '../../services/mascotasService';

const MascotaDetail = () => {
  const { id } = useParams();
  const navigate = useNavigate();
  const [data, setData] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  const [activeTab, setActiveTab] = useState('informacion');

  const formatEstado = (estado) => {
    if (!estado) return 'Desconocido';
    const clean = estado.replace(/_/g, ' ');
    return clean.split(' ').map(word => 
        word.charAt(0).toUpperCase() + word.slice(1)
    ).join(' ');
  };

  const formatTipoMovimiento = (tipo) => {
    const tipos = {
      'ingreso': 'Ingreso',
      'traslado': 'Traslado',
      'salida': 'Salida',
      'retorno': 'Retorno',
      'cuarentena': 'Cuarentena',
      'adopcion': 'Para Adopción'
    };
    return tipos[tipo] || formatEstado(tipo);
  };

  const formatEstadoSolicitud = (estado) => {
    const estados = {
      'pendiente': 'Pendiente',
      'aprobada': 'Aprobada',
      'rechazada': 'Rechazada'
    };
    return estados[estado] || formatEstado(estado);
  };

  const formatTipoVivienda = (vivienda) => {
    const tipos = {
      'casa': 'Casa',
      'departamento': 'Departamento',
      'finca': 'Finca',
      'otro': 'Otro'
    };
    return tipos[vivienda] || formatEstado(vivienda);
  };

  useEffect(() => {
    loadMascota();
  }, [id]);

  const loadMascota = async () => {
    try {
      setLoading(true);
      setError(null);
      console.log(`🔄 Cargando detalles de mascota ID: ${id}`);
      const response = await mascotasService.getById(id);
      console.log('✅ Detalles de mascota COMPLETOS:', response.data);
      setData(response.data);
    } catch (err) {
      console.error('❌ Error cargando mascota:', err);
      setError(err.response?.data?.message || 'Error cargando detalles de la mascota');
    } finally {
      setLoading(false);
    }
  };

  // Accesores para obtener los datos de forma más fácil
  const mascota = data?.mascota || data;
  const estadoSalud = data?.estado_salud;
  const estadoAdopcion = data?.estado_adopcion;
  const ubicacionActual = data?.ubicacion_actual;

  // Función para determinar el mensaje de estado de adopción
  const getMensajeAdopcion = () => {
    if (!estadoAdopcion) return '';
    
    if (estadoAdopcion === 'adoptado') {
      return 'Esta mascota ya fue adoptada';
    }
    
    if (estadoAdopcion === 'en_proceso') {
      const solicitudesPendientes = mascota?.solicitudes_adopcion?.filter(s => s.estado === 'pendiente') || [];
      return `Tiene ${solicitudesPendientes.length} solicitud(es) de adopción en proceso`;
    }
    
    if (estadoSalud !== 'sano') {
      return 'No disponible por razones de salud';
    }
    
    return 'Disponible para adopción';
  };

  // Obtener última consulta médica
  const getUltimaConsulta = () => {
    if (!mascota?.consultasMedicas?.length) return mascota?.ultima_consulta || null;
    return mascota.consultasMedicas[mascota.consultasMedicas.length - 1];
  };

  // Obtener último movimiento
  const getUltimoMovimiento = () => {
    if (!mascota?.movimientos?.length) return null;
    return mascota.movimientos[mascota.movimientos.length - 1];
  };

  // Obtener consultas médicas (usa ultima_consulta si no hay array)
  const getConsultasMedicas = () => {
    if (mascota?.consultasMedicas?.length > 0) {
      return mascota.consultasMedicas;
    }
    if (mascota?.ultima_consulta) {
      return [mascota.ultima_consulta];
    }
    return [];
  };

  // Obtener movimientos
  const getMovimientos = () => {
    return mascota?.movimientos || [];
  };

  // Obtener solicitudes de adopción
  const getSolicitudesAdopcion = () => {
    return mascota?.solicitudes_adopcion || [];
  };

  if (loading) {
    return (
      <div className="max-w-6xl mx-auto p-6">
        <div className="text-center py-12">
          <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mx-auto"></div>
          <p className="text-gray-600 mt-4">Cargando detalles de la mascota...</p>
        </div>
      </div>
    );
  }

  if (error) {
    return (
      <div className="max-w-6xl mx-auto p-6">
        <div className="bg-red-50 border border-red-200 rounded-lg p-6 text-center">
          <h2 className="text-xl font-semibold text-red-800 mb-2">Error</h2>
          <p className="text-red-600 mb-4">{error}</p>
          <div className="space-x-4">
            <button
              onClick={() => navigate('/mascotas/lista')}
              className="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700"
            >
              Volver a la lista
            </button>
            <button
              onClick={loadMascota}
              className="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700"
            >
              Reintentar
            </button>
          </div>
        </div>
      </div>
    );
  }

  if (!mascota) {
    return (
      <div className="max-w-6xl mx-auto p-6">
        <div className="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
          <h2 className="text-xl font-semibold text-yellow-800">Mascota no encontrada</h2>
          <p className="text-yellow-600 mt-2">La mascota solicitada no existe.</p>
          <button
            onClick={() => navigate('/mascotas/lista')}
            className="mt-4 bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700"
          >
            Volver a la lista
          </button>
        </div>
      </div>
    );
  }

  const ultimaConsulta = getUltimaConsulta();
  const ultimoMovimiento = getUltimoMovimiento();
  const mensajeAdopcion = getMensajeAdopcion();
  const consultasMedicas = getConsultasMedicas();
  const movimientos = getMovimientos();
  const solicitudesAdopcion = getSolicitudesAdopcion();

  return (
    <div className="max-w-6xl mx-auto p-6">
      {/* Header */}
      <div className="flex justify-between items-start mb-6">
        <div>
          <h1 className="text-3xl font-bold text-gray-900">Detalles de Mascota</h1>
          <p className="text-gray-600 mt-2">Información completa de {mascota.nombre}</p>
        </div>
        <div className="space-x-2">
          <Link
            to="/mascotas/lista"
            className="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700"
          >
            ← Volver a la lista
          </Link>
          <Link
            to={`/mascotas/editar/${id}`}
            className="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700"
          >
            Editar
          </Link>
        </div>
      </div>

      {/* Tarjeta principal */}
      <div className="bg-white shadow-lg rounded-lg overflow-hidden mb-6">
        {/* Header con foto y nombre */}
        <div className="bg-gradient-to-r from-blue-500 to-purple-600 p-6 text-white">
          <div className="flex items-center">
            <div className="flex-shrink-0">
              {mascota.foto ? (
                <img
                  className="h-24 w-24 rounded-full border-4 border-white object-cover"
                  src={mascota.foto}
                  alt={mascota.nombre}
                />
              ) : (
                <div className="h-24 w-24 rounded-full border-4 border-white bg-white bg-opacity-20 flex items-center justify-center">
                  <span className="text-2xl font-bold">
                    {mascota.nombre?.charAt(0) || 'M'}
                  </span>
                </div>
              )}
            </div>
            <div className="ml-6">
              <h2 className="text-3xl font-bold">{mascota.nombre}</h2>
              <p className="text-blue-100 text-lg">
                {mascota.tipo} • {mascota.raza} • {mascota.genero}
              </p>
              <div className="flex items-center mt-2 space-x-4">
                <span className="bg-white bg-opacity-20 px-3 py-1 rounded-full text-sm">
                  ID: {mascota.id_mascota || mascota.id}
                </span>
                <span className={`px-3 py-1 rounded-full text-sm font-medium ${
                  estadoAdopcion === 'disponible' 
                    ? 'bg-green-500 text-white'
                    : estadoAdopcion === 'en_proceso'
                    ? 'bg-yellow-500 text-white'
                    : 'bg-red-500 text-white'
                }`}>
                  {formatEstado(estadoAdopcion) || 'Disponible'}
                </span>
                <span className={`px-3 py-1 rounded-full text-sm font-medium ${
                  estadoSalud === 'sano' 
                    ? 'bg-green-500 text-white'
                    : estadoSalud === 'en_tratamiento'
                    ? 'bg-yellow-500 text-white'
                    : 'bg-red-500 text-white'
                }`}>
                  {formatEstado(estadoSalud) || 'Sano'}
                </span>
              </div>
            </div>
          </div>
        </div>

        {/* Tabs de navegación */}
        <div className="border-b border-gray-200">
          <nav className="flex space-x-8 px-6">
            <button
              onClick={() => setActiveTab('informacion')}
              className={`py-4 px-1 border-b-2 font-medium text-sm ${
                activeTab === 'informacion'
                  ? 'border-indigo-500 text-indigo-600'
                  : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
              }`}
            >
              Información General
            </button>
            <button
              onClick={() => setActiveTab('solicitudes')}
              className={`py-4 px-1 border-b-2 font-medium text-sm ${
                activeTab === 'solicitudes'
                  ? 'border-indigo-500 text-indigo-600'
                  : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
              }`}
            >
              Solicitudes de Adopción ({solicitudesAdopcion.length})
            </button>
            <button
              onClick={() => setActiveTab('movimientos')}
              className={`py-4 px-1 border-b-2 font-medium text-sm ${
                activeTab === 'movimientos'
                  ? 'border-indigo-500 text-indigo-600'
                  : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
              }`}
            >
              Movimientos ({movimientos.length})
            </button>
            <button
              onClick={() => setActiveTab('consultas')}
              className={`py-4 px-1 border-b-2 font-medium text-sm ${
                activeTab === 'consultas'
                  ? 'border-indigo-500 text-indigo-600'
                  : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
              }`}
            >
              Consultas Médicas ({consultasMedicas.length})
            </button>
          </nav>
        </div>

        {/* Contenido de los tabs */}
        <div className="p-6">
          {/* Tab: Información General */}
          {activeTab === 'informacion' && (
            <div className="space-y-6">
              <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                {/* Información básica */}
                <div className="space-y-4">
                  <h3 className="text-xl font-semibold text-gray-900 border-b pb-2">
                    Información Básica
                  </h3>
                  
                  <div className="space-y-3">
                    <div className="flex justify-between">
                      <span className="font-medium text-gray-700">Nombre:</span>
                      <span className="text-gray-900">{mascota.nombre}</span>
                    </div>
                    <div className="flex justify-between">
                      <span className="font-medium text-gray-700">Tipo:</span>
                      <span className="text-gray-900 capitalize">{mascota.tipo}</span>
                    </div>
                    <div className="flex justify-between">
                      <span className="font-medium text-gray-700">Raza:</span>
                      <span className="text-gray-900">{mascota.raza}</span>
                    </div>
                    <div className="flex justify-between">
                      <span className="font-medium text-gray-700">Género:</span>
                      <span className="text-gray-900 capitalize">{mascota.genero}</span>
                    </div>
                    <div className="flex justify-between">
                      <span className="font-medium text-gray-700">Chip:</span>
                      <span className={`font-medium ${
                        mascota.chip ? 'text-green-600' : 'text-gray-500'
                      }`}>
                        {mascota.chip || 'No tiene chip'}
                      </span>
                    </div>
                  </div>
                </div>

                {/* Estado y situación */}
                <div className="space-y-4">
                  <h3 className="text-xl font-semibold text-gray-900 border-b pb-2">
                    Estado Actual
                  </h3>
                  
                  <div className="space-y-3">
                    <div className="flex justify-between">
                      <span className="font-medium text-gray-700">Estado de adopción:</span>
                      <span className={`font-medium ${
                        estadoAdopcion === 'disponible' 
                          ? 'text-green-600'
                          : estadoAdopcion === 'en_proceso'
                          ? 'text-yellow-600'
                          : 'text-red-600'
                      }`}>
                        {formatEstado(estadoAdopcion) || 'Disponible'}
                      </span>
                    </div>
                    <div className="flex justify-between">
                      <span className="font-medium text-gray-700">Estado de salud:</span>
                      <span className={`font-medium ${
                        estadoSalud === 'sano' 
                          ? 'text-green-600'
                          : estadoSalud === 'en_tratamiento'
                          ? 'text-yellow-600'
                          : 'text-red-600'
                      }`}>
                        {formatEstado(estadoSalud) || 'Sano'}
                      </span>
                    </div>
                    <div className="flex justify-between">
                      <span className="font-medium text-gray-700">Situación:</span>
                      <span className={`font-medium ${
                        estadoAdopcion === 'disponible' 
                          ? 'text-green-600'
                          : 'text-yellow-600'
                      }`}>
                        {mensajeAdopcion}
                      </span>
                    </div>
                  </div>
                </div>
              </div>

              {/* Información del cuidador */}
              {mascota.cuidador && (
                <div className="p-4 bg-gray-50 rounded-lg">
                  <h3 className="text-lg font-semibold text-gray-900 mb-3">Cuidador Responsable</h3>
                  <div className="flex items-center">
                    <div className="flex-shrink-0">
                      <div className="h-12 w-12 bg-indigo-100 rounded-full flex items-center justify-center">
                        <span className="text-indigo-600 font-semibold">
                          {mascota.cuidador.persona?.nombre?.charAt(0) || 'C'}
                        </span>
                      </div>
                    </div>
                    <div className="ml-4">
                      <p className="text-sm font-medium text-gray-900">
                        {mascota.cuidador.persona?.nombre_completo || 'Cuidador no especificado'}
                      </p>
                      <p className="text-sm text-gray-500">
                        {mascota.cuidador.email}
                      </p>
                    </div>
                  </div>
                </div>
              )}

              {/* Ubicación actual */}
              {ubicacionActual && (
                <div className="p-4 bg-blue-50 rounded-lg">
                  <h3 className="text-lg font-semibold text-gray-900 mb-3">Ubicación Actual</h3>
                  <div className="space-y-2">
                    <div className="flex justify-between">
                      <span className="font-medium text-gray-700">Último movimiento:</span>
                      <span className="text-gray-900 capitalize">
                        {formatEstado(ubicacionActual.tipo_movimiento)}
                      </span>
                    </div>
                    <div className="flex justify-between">
                      <span className="font-medium text-gray-700">Fecha:</span>
                      <span className="text-gray-900">
                        {new Date(ubicacionActual.fecha_movimiento).toLocaleDateString()}
                      </span>
                    </div>
                  </div>
                </div>
              )}

              {/* Resumen rápido */}
              <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                {/* Última consulta */}
                <div className="bg-blue-50 p-4 rounded-lg">
                  <h4 className="font-semibold text-blue-900 mb-2">Última Consulta</h4>
                  {ultimaConsulta ? (
                    <div className="text-sm">
                      <p className="text-blue-700">
                        {new Date(ultimaConsulta.fecha_consulta).toLocaleDateString()}
                      </p>
                      <p className="text-blue-600 truncate">
                        {ultimaConsulta.diagnostico || 'Sin diagnóstico'}
                      </p>
                    </div>
                  ) : (
                    <p className="text-blue-600 text-sm">No hay consultas registradas</p>
                  )}
                  <button 
                    onClick={() => setActiveTab('consultas')}
                    className="text-blue-600 hover:text-blue-800 text-sm font-medium mt-2"
                  >
                    Ver todas las consultas →
                  </button>
                </div>

                {/* Último movimiento */}
                <div className="bg-green-50 p-4 rounded-lg">
                  <h4 className="font-semibold text-green-900 mb-2">Último Movimiento</h4>
                  {ultimoMovimiento ? (
                    <div className="text-sm">
                      <p className="text-green-700 capitalize">
                        {ultimoMovimiento.tipo_movimiento}
                      </p>
                      <p className="text-green-600">
                        {new Date(ultimoMovimiento.fecha_movimiento).toLocaleDateString()}
                      </p>
                    </div>
                  ) : (
                    <p className="text-green-600 text-sm">No hay movimientos</p>
                  )}
                  <button 
                    onClick={() => setActiveTab('movimientos')}
                    className="text-green-600 hover:text-green-800 text-sm font-medium mt-2"
                  >
                    Ver historial completo →
                  </button>
                </div>

                {/* Solicitudes activas */}
                <div className="bg-yellow-50 p-4 rounded-lg">
                  <h4 className="font-semibold text-yellow-900 mb-2">Solicitudes de Adopción</h4>
                  <div className="text-sm">
                    <p className="text-yellow-700">
                      {mascota.solicitudes_adopcion?.filter(s => s.estado === 'pendiente').length || 0} pendientes
                    </p>
                    <p className="text-yellow-600">
                      {mascota.solicitudes_adopcion?.filter(s => s.estado === 'aprobada').length || 0} aprobadas
                    </p>
                  </div>
                  <button 
                    onClick={() => setActiveTab('solicitudes')}
                    className="text-yellow-600 hover:text-yellow-800 text-sm font-medium mt-2"
                  >
                    Gestionar solicitudes →
                  </button>
                </div>
              </div>
            </div>
          )}

          {/* Tab: Solicitudes de Adopción */}
          {activeTab === 'solicitudes' && (
            <div className="space-y-6">
              <h3 className="text-2xl font-semibold text-gray-900 border-b pb-4">
                Solicitudes de Adopción
              </h3>
              
              {solicitudesAdopcion.length > 0 ? (
                <div className="space-y-6">
                  {solicitudesAdopcion.map((solicitud) => (
                    <div key={solicitud.id_solicitud} className="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                      <div className="flex justify-between items-start mb-4">
                        <div className="flex-1">
                          <h4 className="text-xl font-semibold text-gray-900 mb-2">
                            Solicitante: {solicitud.adoptante?.persona?.nombre_completo || 'No especificado'}
                          </h4>
                          <div className="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                              <p><strong>Fecha de solicitud:</strong> {new Date(solicitud.fecha_solicitud).toLocaleDateString()}</p>
                              <p><strong>Teléfono:</strong> {solicitud.adoptante?.persona?.telefono || 'No especificado'}</p>
                              <p><strong>CI:</strong> {solicitud.adoptante?.persona?.ci || 'No especificado'}</p>
                            </div>
                            <div>
                              <p><strong>Tipo de vivienda:</strong> {formatTipoVivienda(solicitud.vivienda)}</p>
                              <p><strong>Experiencia con mascotas:</strong> {solicitud.experiencia_mascotas || 'No especificada'}</p>
                              <p><strong>Otros animales:</strong> {solicitud.otros_animales ? 'Sí' : 'No'}</p>
                            </div>
                          </div>
                        </div>
                        <div className="ml-4">
                          <span className={`px-3 py-1 rounded-full text-sm font-medium ${
                            solicitud.estado === 'pendiente' 
                              ? 'bg-yellow-100 text-yellow-800 border border-yellow-300'
                              : solicitud.estado === 'aprobada'
                              ? 'bg-green-100 text-green-800 border border-green-300'
                              : 'bg-red-100 text-red-800 border border-red-300'
                          }`}>
                            {formatEstadoSolicitud(solicitud.estado)}
                          </span>
                        </div>
                      </div>
                      
                      <div className="space-y-3">
                        <div>
                          <h5 className="font-semibold text-gray-700 mb-1">Motivo de adopción:</h5>
                          <p className="text-gray-600 bg-gray-50 p-3 rounded-lg">
                            {solicitud.motivo_adopcion || 'No especificado'}
                          </p>
                        </div>
                        
                        {solicitud.observaciones && (
                          <div>
                            <h5 className="font-semibold text-gray-700 mb-1">Observaciones adicionales:</h5>
                            <p className="text-gray-600 bg-blue-50 p-3 rounded-lg">
                              {solicitud.observaciones}
                            </p>
                          </div>
                        )}
                      </div>
                    </div>
                  ))}
                </div>
              ) : (
                <div className="text-center py-12">
                  <div className="text-gray-400 text-6xl mb-4">📝</div>
                  <h4 className="text-xl font-semibold text-gray-900 mb-2">No hay solicitudes de adopción</h4>
                  <p className="text-gray-600">Esta mascota no tiene solicitudes de adopción registradas.</p>
                </div>
              )}
            </div>
          )}

          {/* Tab: Movimientos */}
          {activeTab === 'movimientos' && (
            <div className="space-y-6">
              <h3 className="text-2xl font-semibold text-gray-900 border-b pb-4">
                Historial de Movimientos
              </h3>
              
              {movimientos.length > 0 ? (
                <div className="space-y-4">
                  {movimientos.map((movimiento) => (
                    <div key={movimiento.id_movimiento} className="border-l-4 border-blue-500 pl-4 py-4 hover:bg-gray-50 rounded-r-lg transition-colors">
                      <div className="flex justify-between items-start mb-2">
                        <div className="flex-1">
                          <h4 className="text-lg font-semibold text-gray-900 capitalize">
                            {formatTipoMovimiento(movimiento.tipo_movimiento)}
                          </h4>
                          <div className="grid grid-cols-1 md:grid-cols-2 gap-2 mt-2 text-sm">
                            <div>
                              <p><strong>Ubicación:</strong> {movimiento.ubicacion?.nombre_recinto || 'No especificada'}</p>
                              <p><strong>Tipo de ubicación:</strong> {formatEstado(movimiento.ubicacion?.tipo_ubicacion)}</p>
                            </div>
                            <div>
                              <p><strong>Fecha y hora:</strong> {new Date(movimiento.fecha_movimiento).toLocaleString()}</p>
                              <p><strong>Registrado por:</strong> {movimiento.registradoPor?.persona?.nombre_completo || 'Sistema'}</p>
                            </div>
                          </div>
                        </div>
                        <div className="ml-4 text-right">
                          <span className={`px-2 py-1 rounded text-xs font-medium ${
                            movimiento.tipo_movimiento === 'ingreso' 
                              ? 'bg-green-100 text-green-800'
                              : movimiento.tipo_movimiento === 'salida'
                              ? 'bg-red-100 text-red-800'
                              : 'bg-blue-100 text-blue-800'
                          }`}>
                            {formatTipoMovimiento(movimiento.tipo_movimiento)}
                          </span>
                        </div>
                      </div>
                      
                      {movimiento.observaciones && (
                        <div className="mt-2">
                          <p className="text-sm text-gray-600 bg-gray-50 p-2 rounded">
                            <strong>Observaciones:</strong> {movimiento.observaciones}
                          </p>
                        </div>
                      )}
                    </div>
                  ))}
                </div>
              ) : (
                <div className="text-center py-12">
                  <div className="text-gray-400 text-6xl mb-4">🚶‍♂️</div>
                  <h4 className="text-xl font-semibold text-gray-900 mb-2">No hay movimientos registrados</h4>
                  <p className="text-gray-600">No se han registrado movimientos para esta mascota.</p>
                </div>
              )}
            </div>
          )}

          {/* Tab: Consultas Médicas */}
          {activeTab === 'consultas' && (
            <div className="space-y-6">
              <h3 className="text-2xl font-semibold text-gray-900 border-b pb-4">
                Historial de Consultas Médicas
              </h3>
              
              {consultasMedicas.length > 0 ? (
                <div className="space-y-6">
                  {consultasMedicas.map((consulta) => (
                    <div key={consulta.id_consulta} className="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                      <div className="flex justify-between items-start mb-4">
                        <h4 className="text-xl font-semibold text-gray-900">
                          Consulta del {new Date(consulta.fecha_consulta).toLocaleDateString()}
                        </h4>
                        <div className="text-right text-sm text-gray-500">
                          <p>Veterinario: {consulta.veterinario?.persona?.nombre_completo || 'No especificado'}</p>
                          {consulta.proxima_consulta && (
                            <p>Próxima cita: {new Date(consulta.proxima_consulta).toLocaleDateString()}</p>
                          )}
                        </div>
                      </div>
                      
                      <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div className="space-y-3">
                          <div className="bg-blue-50 p-3 rounded-lg">
                            <h5 className="font-semibold text-blue-900 mb-1">Diagnóstico</h5>
                            <p className="text-blue-800">{consulta.diagnostico || 'No especificado'}</p>
                          </div>
                          
                          <div className="bg-green-50 p-3 rounded-lg">
                            <h5 className="font-semibold text-green-900 mb-1">Tratamiento</h5>
                            <p className="text-green-800">{consulta.tratamiento || 'No especificado'}</p>
                          </div>
                        </div>
                        
                        <div className="space-y-3">
                          <div className="bg-yellow-50 p-3 rounded-lg">
                            <h5 className="font-semibold text-yellow-900 mb-1">Signos Vitales</h5>
                            <div className="grid grid-cols-2 gap-2 text-sm">
                              <p><strong>Peso:</strong> {consulta.peso ? `${consulta.peso} kg` : 'No registrado'}</p>
                              <p><strong>Temperatura:</strong> {consulta.temperatura ? `${consulta.temperatura}°C` : 'No registrada'}</p>
                            </div>
                          </div>
                          
                          <div className="bg-purple-50 p-3 rounded-lg">
                            <h5 className="font-semibold text-purple-900 mb-1">Observaciones</h5>
                            <p className="text-purple-800">{consulta.observaciones || 'Ninguna'}</p>
                          </div>
                        </div>
                      </div>
                    </div>
                  ))}
                </div>
              ) : (
                <div className="text-center py-12">
                  <div className="text-gray-400 text-6xl mb-4">🏥</div>
                  <h4 className="text-xl font-semibold text-gray-900 mb-2">No hay consultas médicas</h4>
                  <p className="text-gray-600">No se han registrado consultas médicas para esta mascota.</p>
                </div>
              )}
            </div>
          )}
        </div>
      </div>

      {/* Debug info removed */}
    </div>
  );
};

export default MascotaDetail;