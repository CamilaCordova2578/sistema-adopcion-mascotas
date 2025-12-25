import React, { useState, useEffect } from 'react';
import { usePDF } from 'react-to-pdf';
import { useReportes } from '../../hooks/useReportes';
import { useRoles } from '../../hooks/useRoles';

const ReporteInventarioDisponible = () => {
  const { loading, error, getInventarioDisponible } = useReportes();
  const { canManageMascotas } = useRoles();
  const [mascotas, setMascotas] = useState([]);
  const [meta, setMeta] = useState(null);

  // Configuración de react-to-pdf
  const { toPDF, targetRef } = usePDF({
    filename: `reporte-inventario-${new Date().toISOString().split('T')[0]}.pdf`,
    page: { 
      margin: 15,
      format: 'a4',
      orientation: 'landscape' // Horizontal para mejor visualización de tablas
    },
    canvas: {
      scale: 2 // Mejor calidad
    }
  });

  useEffect(() => {
    loadReporte();
  }, []);

  const loadReporte = async () => {
    const result = await getInventarioDisponible();
    if (result.success) {
      setMascotas(result.data);
      setMeta(result.meta);
    }
  };

  // Función para formatear fecha en español
  const formatFecha = (fecha) => {
    return new Date(fecha).toLocaleDateString('es-ES', {
      year: 'numeric',
      month: 'long',
      day: 'numeric'
    });
  };

  // Formatear tiempo de estancia (la misma que ya tenías)
  const formatTiempoEstancia = (dias) => {
    if (dias === 0) return 'Menos de 1 día';
    if (dias === 1) return '1 día';
    if (dias < 30) return `${dias} días`;
    
    const meses = Math.floor(dias / 30);
    const diasRestantes = dias % 30;
    
    if (meses === 1) {
      return diasRestantes > 0 ? `1 mes y ${diasRestantes} días` : '1 mes';
    }
    
    return diasRestantes > 0 ? `${meses} meses y ${diasRestantes} días` : `${meses} meses`;
  };

  // Si no tiene permisos
  if (!canManageMascotas) {
    return (
      <div className="max-w-4xl mx-auto p-6">
        <div className="bg-red-50 border border-red-200 rounded-lg p-6 text-center">
          <h2 className="text-xl font-semibold text-red-800">Acceso Denegado</h2>
          <p className="text-red-600 mt-2">
            No tienes permisos para ver este reporte. 
          </p>
        </div>
      </div>
    );
  }

  return (
    <div className="max-w-7xl mx-auto p-6">
      {/* Header con botón de PDF */}
      <div className="flex justify-between items-center mb-8">
        <div>
          <h1 className="text-3xl font-bold text-gray-900">Reporte de Inventario Disponible</h1>
          <p className="text-gray-600 mt-2">
            Mascotas disponibles para adopción y su tiempo de estancia
          </p>
        </div>
        <div className="flex items-center gap-4">
          <button
            onClick={loadReporte}
            disabled={loading}
            className="flex items-center gap-2 bg-gray-100 text-gray-700 px-4 py-3 rounded-lg hover:bg-gray-200 font-medium disabled:opacity-50 transition-colors"
          >
            <span className={loading ? 'animate-spin' : ''}></span>
            {loading ? 'Actualizando...' : 'Actualizar'}
          </button>
          
          {/* Botón para generar PDF */}
          <button
            onClick={() => toPDF()}
            disabled={loading || mascotas.length === 0}
            className="flex items-center gap-2 bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 font-medium disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
          >
            Descargar PDF
          </button>
        </div>
      </div>

      {/* Contenido que se convertirá a PDF */}
      <div ref={targetRef} className="bg-white p-6 rounded-lg shadow-lg">
        {/* Encabezado del PDF */}
        <div className="text-center mb-8 border-b border-gray-200 pb-6">
          <h1 className="text-2xl font-bold text-gray-900 mb-2">
            Reporte de Inventario - Mascotas Disponibles
          </h1>
          <p className="text-gray-600">
            Generado el {formatFecha(new Date())}
          </p>
          {meta && (
            <p className="text-gray-500 text-sm mt-2">
              Total de mascotas: {meta.total_mascotas} | 
              Tiempo promedio: {Math.round(meta.tiempo_promedio_estancia)} días
            </p>
          )}
        </div>

        {/* Loading State */}
        {loading && (
          <div className="text-center py-12">
            <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mx-auto"></div>
            <p className="text-gray-600 mt-4">Generando reporte...</p>
          </div>
        )}

        {/* Error State */}
        {error && !loading && (
          <div className="bg-red-50 border border-red-200 rounded-lg p-6 mb-6">
            <h2 className="text-lg font-semibold text-red-800 mb-2">Error al cargar el reporte</h2>
            <p className="text-red-600">{error}</p>
          </div>
        )}

        {/* Tabla de Mascotas */}
        {!loading && !error && mascotas.length > 0 && (
          <div className="overflow-x-auto">
            <table className="min-w-full divide-y divide-gray-200">
              <thead className="bg-gray-50">
                <tr>
                  <th className="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">
                    ID
                  </th>
                  <th className="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">
                    Nombre
                  </th>
                  <th className="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">
                    Tipo
                  </th>
                  <th className="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">
                    Género
                  </th>
                  <th className="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">
                    Fecha Ingreso
                  </th>
                  <th className="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border border-gray-200">
                    Tiempo de Estancia
                  </th>
                </tr>
              </thead>
              <tbody className="bg-white divide-y divide-gray-200">
                {mascotas.map((mascota, index) => (
                  <tr key={mascota.id_mascota} className={index % 2 === 0 ? 'bg-white' : 'bg-gray-50'}>
                    <td className="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900 border border-gray-200">
                      {mascota.id_mascota}
                    </td>
                    <td className="px-4 py-3 whitespace-nowrap border border-gray-200">
                      <div className="text-sm font-semibold text-gray-900">
                        {mascota.nombre}
                      </div>
                    </td>
                    <td className="px-4 py-3 whitespace-nowrap border border-gray-200">
                      <span className="text-sm text-gray-900 capitalize">
                        {mascota.tipo}
                      </span>
                    </td>
                    <td className="px-4 py-3 whitespace-nowrap border border-gray-200">
                      <span className="text-sm text-gray-900 capitalize">
                        {mascota.genero}
                      </span>
                    </td>
                    <td className="px-4 py-3 whitespace-nowrap text-sm text-gray-900 border border-gray-200">
                      {formatFecha(mascota.created_at)}
                    </td>
                    <td className="px-4 py-3 whitespace-nowrap border border-gray-200">
                      <span className={`inline-flex items-center px-2 py-1 rounded text-xs font-medium ${
                        mascota.tiempo_estancia_dias > 90 
                          ? 'bg-red-100 text-red-800'
                          : mascota.tiempo_estancia_dias > 30
                          ? 'bg-yellow-100 text-yellow-800'
                          : 'bg-green-100 text-green-800'
                      }`}>
                        {formatTiempoEstancia(mascota.tiempo_estancia_dias)}
                      </span>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}

        {/* Mensaje cuando no hay mascotas */}
        {!loading && !error && mascotas.length === 0 && (
          <div className="text-center py-12">
            <div className="text-gray-400 text-4xl mb-4">📊</div>
            <h3 className="text-lg font-semibold text-gray-900 mb-2">No hay mascotas disponibles</h3>
            <p className="text-gray-600">
              No se encontraron mascotas disponibles para adopción.
            </p>
          </div>
        )}

        {/* Pie de página para el PDF */}
        {!loading && mascotas.length > 0 && (
          <div className="mt-8 pt-6 border-t border-gray-200">
            <div className="flex justify-between items-center text-sm text-gray-500">
              <div>
                <strong>Leyenda:</strong> 
                <span className="ml-2 text-green-600">● Menos de 30 días</span>
                <span className="ml-3 text-yellow-600">● 1-3 meses</span>
                <span className="ml-3 text-red-600">● Más de 3 meses</span>
              </div>
              <div>
                Página 1 de 1
              </div>
            </div>
          </div>
        )}
      </div>

      {/* Información adicional (solo visible en web, no en PDF) */}
      {!loading && mascotas.length > 0 && (
        <div className="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
          <h4 className="font-semibold text-blue-800 mb-2">💡 Consejo para el PDF:</h4>
          <p className="text-blue-700 text-sm">
            El reporte se generará en formato horizontal (A4 landscape) para mejor visualización de la tabla. 
            Asegúrate de tener conexión a internet para la generación del PDF.
          </p>
        </div>
      )}
    </div>
  );
};

export default ReporteInventarioDisponible;