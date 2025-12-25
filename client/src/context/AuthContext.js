import React, { createContext, useState, useContext } from 'react';
import { authService } from '../services/authService';

const AuthContext = createContext();

export const useAuth = () => {
  const context = useContext(AuthContext);
  if (!context) {
    throw new Error('useAuth debe usarse dentro de un AuthProvider');
  }
  return context;
};

export const AuthProvider = ({ children }) => {
  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(false);

  const register = async (userData) => {
    setLoading(true);
    try {
      const data = await authService.register(userData);
      const { token, user } = data;
      
      localStorage.setItem('authToken', token);
      localStorage.setItem('user', JSON.stringify(user));
      setUser(user);
      
      return { success: true, data };
    } catch (error) {
      console.error('Error completo en registro:', error);
      
      // Manejar diferentes tipos de errores
      if (error.response?.data?.errors) {
        const validationErrors = Object.values(error.response.data.errors).flat();
        return { success: false, error: validationErrors.join(', ') };
      }
      
      if (error.response?.data?.message) {
        return { success: false, error: error.response.data.message };
      }
      
      if (error.code === 'NETWORK_ERROR' || !error.response) {
        return { success: false, error: 'Error de conexión. Verifica que el servidor esté funcionando.' };
      }
      
      return { success: false, error: 'Error en el registro: ' + (error.response?.statusText || 'Error desconocido') };
    } finally {
      setLoading(false);
    }
  };

  // Por ahora solo implementamos register
  const login = async (credentials) => {
  try {
    console.log('🔐 Iniciando proceso de login...');
    const data = await authService.login(credentials);
    const { token, user } = data;
    
    localStorage.setItem('authToken', token);
    localStorage.setItem('user', JSON.stringify(user));
    setUser(user);
    
    console.log('✅ Login exitoso:', user);
    return { success: true, data };
  } catch (error) {
    console.error('💥 Error completo en login:', error);
    
    // Manejo detallado de errores
    if (!error.response) {
      return { 
        success: false, 
        error: 'Error de conexión. Verifica que el servidor esté funcionando en http://localhost:8000' 
      };
    }
    
    const status = error.response.status;
    const errorData = error.response.data;
    
    switch (status) {
      case 401:
        return { 
          success: false, 
          error: errorData.error || 'Credenciales incorrectas. Verifica tu email y contraseña.' 
        };
      case 422:
        return { 
          success: false, 
          error: 'Datos de entrada inválidos.' 
        };
      case 419:
        return { 
          success: false, 
          error: 'Error de sesión. Intenta recargar la página.' 
        };
      case 500:
        return { 
          success: false, 
          error: 'Error del servidor. Intenta más tarde.' 
        };
      default:
        return { 
          success: false, 
          error: errorData.message || errorData.error || `Error ${status}: No se pudo iniciar sesión` 
        };
    }
  }
    };

  const logout = () => {
    localStorage.removeItem('authToken');
    localStorage.removeItem('user');
    setUser(null);
  };

  const value = {
    user,
    login,
    register,
    logout,
    loading
  };

  return (
    <AuthContext.Provider value={value}>
      {children}
    </AuthContext.Provider>
  );
};