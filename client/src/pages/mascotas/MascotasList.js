import React, { useState } from 'react';
import { Link } from 'react-router-dom';
import { useMascotas } from '../../hooks/useMascotas';
import { useRoles } from '../../hooks/useRoles';

const MascotasList = () => {
  const { 
    mascotas, 
    loading, 
    error, 
    pagination, 
    deleteMascota, 
    refetch, 
    changePage 
  } = useMascotas();
  
  const { canManageMascotas, canDeleteMascotas } = useRoles();
  const [deleteLoading, setDeleteLoading] = useState(null);
  const [refetchLoading, setRefetchLoading] = useState(false);

  // Si no tiene permisos
  if (!canManageMascotas) {
    return (
      <div className="max-w-4xl mx-auto p-6">
        <div className="bg-red-50 border border-red-200 rounded-lg p-6 text-center">
          <h2 className="text-xl font-semibold text-red-800">Acceso Denegado</h2>
          <p className="text-red-600 mt-2">
            No tienes permisos para gestionar mascotas. 
            Tu rol actual no es cuidador ni administrador.
          </p>
          <Link 
            to="/dashboard" 
            className="text-indigo-600 hover:text-indigo-500 mt-4 inline-block"
          >
            Volver al Dashboard
          </Link>
        </div>
      </div>
    );
  }

  // Loading state
  if (loading && !refetchLoading) {
    return (
      <div className="max-w-4xl mx-auto p-6">
        <div className="text-center py-12">
          <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mx-auto"></div>
          <p className="text-gray-600 mt-4">Cargando mascotas...</p>
        </div>
      </div>
    );
  }

  // Error state
  if (error && !refetchLoading) {
    return (
      <div className="max-w-4xl mx-auto p-6">
        <div className="bg-red-50 border border-red-200 rounded-lg p-6">
          <h2 className="text-lg font-semibold text-red-800 mb-2">Error al cargar mascotas</h2>
          <p className="text-red-600">{error}</p>
          <div className="flex gap-3 mt-4">
            <button 
              onClick={() => window.location.reload()}
              className="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700"
            >
              Reintentar
            </button>
            <button 
              onClick={async () => {
                setRefetchLoading(true);
                await refetch();
                setRefetchLoading(false);
              }}
              disabled={refetchLoading}
              className="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 disabled:opacity-50"
            >
              {refetchLoading ? 'Recargando...' : 'Recargar datos'}
            </button>
          </div>
        </div>
      </div>
    );
  }

  const handleDelete = async (id, nombre) => {
    if (!window.confirm(`¿Estás seguro de eliminar a "${nombre}"? Esta acción no se puede deshacer.`)) {
      return;
    }

    setDeleteLoading(id);
    const result = await deleteMascota(id);
    setDeleteLoading(null);

    if (!result.success) {
      alert(`Error: ${result.error}`);
    }
  };

  const handleRefresh = async () => {
    setRefetchLoading(true);
    await refetch();
    setRefetchLoading(false);
  };

  const handlePageChange = async (newPage) => {
    await changePage(newPage);
    // Scroll suave hacia arriba
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  // Componente de paginación
  const Pagination = () => {
    const { current_page, last_page, total, per_page } = pagination;
    
    if (last_page <= 1) return null;

    const startItem = (current_page - 1) * per_page + 1;
    const endItem = Math.min(current_page * per_page, total);

    return (
      <div className="flex flex-col sm:flex-row items-center justify-between px-6 py-4 bg-white border-t border-gray-200">
        <div className="text-sm text-gray-700 mb-4 sm:mb-0">
          Mostrando <span className="font-semibold">{startItem}-{endItem}</span> de{' '}
          <span className="font-semibold">{total}</span> mascotas
        </div>
        
        <div className="flex items-center space-x-1">
          {/* Botón anterior */}
          <button
            onClick={() => handlePageChange(current_page - 1)}
            disabled={current_page === 1}
            className="px-3 py-1 rounded border border-gray-300 bg-white text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            Anterior
          </button>

          {/* Números de página */}
          {Array.from({ length: last_page }, (_, i) => i + 1).map(page => (
            <button
              key={page}
              onClick={() => handlePageChange(page)}
              className={`px-3 py-1 rounded border ${
                current_page === page
                  ? 'bg-indigo-600 text-white border-indigo-600'
                  : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'
              }`}
            >
              {page}
            </button>
          ))}

          {/* Botón siguiente */}
          <button
            onClick={() => handlePageChange(current_page + 1)}
            disabled={current_page === last_page}
            className="px-3 py-1 rounded border border-gray-300 bg-white text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            Siguiente
          </button>
        </div>
      </div>
    );
  };

  return (
    <div className="max-w-6xl mx-auto p-6">
      {/* Header */}
      <div className="flex justify-between items-center mb-8">
        <div>
          <h1 className="text-3xl font-bold text-gray-900">Gestión de Mascotas</h1>
          <p className="text-gray-600 mt-2">
            Administra las mascotas del albergue ({pagination.total} registros totales)
          </p>
          <p className="text-sm text-gray-500">
            Página {pagination.current_page} de {pagination.last_page} | Mostrando {pagination.per_page} mascotas por página
          </p>
        </div>
        <div className="flex items-center gap-4">
          <button
            onClick={handleRefresh}
            disabled={refetchLoading}
            className="flex items-center gap-2 bg-gray-100 text-gray-700 px-4 py-3 rounded-lg hover:bg-gray-200 font-medium disabled:opacity-50 transition-colors"
          >
            <span className={`${refetchLoading ? 'animate-spin' : ''}`}>
              
            </span>
            {refetchLoading ? 'Actualizando...' : 'Actualizar'}
          </button>
          <Link
            to="/mascotas/nueva"
            className="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 font-medium transition-colors"
          >
            + Agregar Mascota
          </Link>
        </div>
      </div>

      {/* Estado de recarga */}
      {refetchLoading && (
        <div className="mb-4 bg-blue-50 border border-blue-200 rounded-lg p-4">
          <div className="flex items-center justify-center">
            <div className="animate-spin rounded-full h-5 w-5 border-b-2 border-blue-600 mr-3"></div>
            <span className="text-blue-700">Actualizando lista de mascotas...</span>
          </div>
        </div>
      )}

      {/* Lista de Mascotas */}
      <div className="bg-white shadow-lg rounded-lg overflow-hidden">
        {mascotas.length === 0 ? (
          <div className="text-center py-16">
            <div className="text-gray-400 text-6xl mb-4">🐾</div>
            <h3 className="text-xl font-semibold text-gray-900 mb-2">No hay mascotas registradas</h3>
            <p className="text-gray-600 mb-6">Comienza agregando la primera mascota al sistema</p>
            <Link
              to="/mascotas/nueva"
              className="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 font-medium"
            >
              Agregar Primera Mascota
            </Link>
          </div>
        ) : (
          <>
            <div className="overflow-x-auto">
              <table className="min-w-full divide-y divide-gray-200">
                <thead className="bg-gray-50">
                  <tr>
                    <th className="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                      Mascota
                    </th>
                    <th className="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                      Tipo
                    </th>
                    <th className="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                      Raza
                    </th>
                    <th className="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                      Género
                    </th>
                    <th className="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                      Chip
                    </th>
                    <th className="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                      Acciones
                    </th>
                  </tr>
                </thead>
                <tbody className="bg-white divide-y divide-gray-200">
                  {mascotas.map((mascota) => (
                    <tr key={mascota.id_mascota || mascota.id} className="hover:bg-gray-50 transition-colors">
                      <td className="px-6 py-4 whitespace-nowrap">
                        <div className="flex items-center">
                          <div className="flex-shrink-0 h-12 w-12 bg-indigo-100 rounded-full flex items-center justify-center">
                            {mascota.foto ? (
                              <img
                                className="h-12 w-12 rounded-full object-cover"
                                src={mascota.foto}
                                alt={mascota.nombre}
                                onError={(e) => {
                                  e.target.style.display = 'none';
                                  e.target.nextSibling.style.display = 'flex';
                                }}
                              />
                            ) : null}
                            <div 
                              className="h-12 w-12 rounded-full bg-indigo-100 flex items-center justify-center"
                              style={{ display: mascota.foto ? 'none' : 'flex' }}
                            >
                              <span className="text-indigo-600 font-semibold text-lg">
                                {mascota.nombre?.charAt(0)?.toUpperCase() || 'M'}
                              </span>
                            </div>
                          </div>
                          <div className="ml-4">
                            <div className="text-lg font-semibold text-gray-900">
                              {mascota.nombre}
                            </div>
                            <div className="text-sm text-gray-500">
                              ID: {mascota.id_mascota || mascota.id}
                            </div>
                          </div>
                        </div>
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap">
                        <span className="capitalize text-lg font-medium text-gray-900">
                          {mascota.tipo}
                        </span>
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap text-lg text-gray-900">
                        {mascota.raza || '—'}
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap">
                        <span className="capitalize text-lg text-gray-900">
                          {mascota.genero}
                        </span>
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap">
                        <span className={`inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ${
                          mascota.chip 
                            ? 'bg-green-100 text-green-800' 
                            : 'bg-gray-100 text-gray-800'
                        }`}>
                          {mascota.chip || 'Sin chip'}
                        </span>
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap text-lg font-medium space-x-3">
                        <Link
                          to={`/mascotas/${mascota.id_mascota || mascota.id}`}
                          className="text-blue-600 hover:text-blue-900 font-semibold transition-colors"
                        >
                          Ver
                        </Link>
                        <Link
                          to={`/mascotas/editar/${mascota.id_mascota || mascota.id}`}
                          className="text-green-600 hover:text-green-900 font-semibold transition-colors"
                        >
                          Editar
                        </Link>
                        {canDeleteMascotas && (
                          <button
                            onClick={() => handleDelete(mascota.id_mascota || mascota.id, mascota.nombre)}
                            disabled={deleteLoading === (mascota.id_mascota || mascota.id)}
                            className="text-red-600 hover:text-red-900 font-semibold disabled:opacity-50 transition-colors"
                          >
                            {deleteLoading === (mascota.id_mascota || mascota.id) ? 'Eliminando...' : 'Eliminar'}
                          </button>
                        )}
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
            
            {/* Paginación */}
            <Pagination />
          </>
        )}
      </div>


    </div>
  );
};

export default MascotasList;