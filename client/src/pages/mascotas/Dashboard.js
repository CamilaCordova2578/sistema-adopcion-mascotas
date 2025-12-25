import React from 'react';
import { useAuth } from '../../context/AuthContext';
import { useRoles } from '../../hooks/useRoles';
import { Link } from 'react-router-dom';

const Dashboard = () => {
  const { user } = useAuth();
  const { canManageMascotas } = useRoles();

  return (
    <div className="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
      <div className="text-center mb-12">
        <h1 className="text-4xl font-extrabold text-gray-900">Dashboard</h1>
        <p className="mt-4 text-xl text-gray-600">
          Bienvenido, {user?.nombre_completo}
        </p>
        <p className="text-lg text-gray-500 capitalize">
          Rol: {user?.rol}
        </p>
      </div>

      {/* Tarjetas de Acceso Rápido */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        {/* Tarjeta de Gestión de Mascotas (solo para cuidadores/admin) */}
        {canManageMascotas && (
          <div className="bg-white overflow-hidden shadow rounded-lg border border-green-200">
            <div className="p-6">
              <div className="flex items-center">
                <div className="flex-shrink-0">
                  <div className="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
                    <span className="text-white text-lg">🐕</span>
                  </div>
                </div>
                <div className="ml-4">
                  <h3 className="text-lg font-medium text-gray-900">Gestión de Mascotas</h3>
                  <p className="text-sm text-gray-500">Administra las mascotas del albergue</p>
                </div>
              </div>
            </div>
            <div className="bg-green-50 px-6 py-4">
              <Link
                to="/mascotas/lista"
                className="text-green-700 hover:text-green-600 font-medium text-sm"
              >
                Gestionar mascotas →
              </Link>
            </div>
          </div>
        )}

        {/* Tarjeta de Reportes (solo para cuidadores/admin) */}
        {canManageMascotas && (
          <div className="bg-white overflow-hidden shadow rounded-lg border border-purple-200">
            <div className="p-6">
              <div className="flex items-center">
                <div className="flex-shrink-0">
                  <div className="w-10 h-10 bg-purple-500 rounded-full flex items-center justify-center">
                    <span className="text-white text-lg">📊</span>
                  </div>
                </div>
                <div className="ml-4">
                  <h3 className="text-lg font-medium text-gray-900">Reportes</h3>
                  <p className="text-sm text-gray-500">Genera reportes de inventario y análisis</p>
                </div>
              </div>
            </div>
            <div className="bg-purple-50 px-6 py-4">
              <Link
                to="/reportes/inventario-disponible"
                className="text-purple-700 hover:text-purple-600 font-medium text-sm"
              >
                Ver reportes →
              </Link>
            </div>
          </div>
        )}

        {/* Tarjeta de Mascotas Disponibles (para todos) */}
        <div className="bg-white overflow-hidden shadow rounded-lg border border-blue-200">
          <div className="p-6">
            <div className="flex items-center">
              <div className="flex-shrink-0">
                <div className="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center">
                  <span className="text-white text-lg">🏠</span>
                </div>
              </div>
              <div className="ml-4">
                <h3 className="text-lg font-medium text-gray-900">Mascotas Disponibles</h3>
                <p className="text-sm text-gray-500">Conoce a los animales en busca de hogar</p>
              </div>
            </div>
          </div>
          <div className="bg-blue-50 px-6 py-4">
            <Link
              to="/mascotas/disponibles"
              className="text-blue-700 hover:text-blue-600 font-medium text-sm"
            >
              Ver mascotas disponibles →
            </Link>
          </div>
        </div>
      </div>

      {/* Información del Usuario */}
      <div className="bg-white shadow rounded-lg p-6">
        <h2 className="text-2xl font-bold text-gray-900 mb-4">
          Información del Usuario
        </h2>
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <h3 className="text-lg font-semibold text-gray-700 mb-2">
              Datos Personales
            </h3>
            <p className="text-gray-600">
              <strong>Nombre completo:</strong> {user?.nombre_completo}
            </p>
            <p className="text-gray-600">
              <strong>Email:</strong> {user?.email}
            </p>
            <p className="text-gray-600">
              <strong>CI:</strong> {user?.persona?.ci || 'No especificado'}
            </p>
            <p className="text-gray-600">
              <strong>Teléfono:</strong> {user?.persona?.telefono || 'No especificado'}
            </p>
          </div>
          <div>
            <h3 className="text-lg font-semibold text-gray-700 mb-2">
              Información del Sistema
            </h3>
            <p className="text-gray-600">
              Has iniciado sesión correctamente en el sistema de gestión del albergue.
            </p>
            <p className="text-gray-600 mt-2">
              <strong>Permisos:</strong>{' '}
              {user?.rol === 'adoptante' 
                ? 'Puedes ver mascotas disponibles y realizar solicitudes de adopción.' 
                : user?.rol === 'cuidador'
                ? 'Puedes gestionar mascotas, movimientos y generar reportes en el albergue.'
                : user?.rol === 'veterinario'
                ? 'Puedes gestionar consultas médicas y historiales de salud.'
                : 'Tienes acceso completo al sistema como administrador.'
              }
            </p>
            {canManageMascotas && (
              <div className="mt-3 space-y-2">
                <p className="text-green-600 font-medium flex items-center">
                  <span className="mr-2">✅</span>
                  Tienes acceso al módulo de gestión de mascotas
                </p>
                <p className="text-purple-600 font-medium flex items-center">
                  <span className="mr-2">✅</span>
                  Tienes acceso al módulo de reportes y análisis
                </p>
              </div>
            )}
          </div>
        </div>
      </div>
    </div>
  );
};

export default Dashboard;