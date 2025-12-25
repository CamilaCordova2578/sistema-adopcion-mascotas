import axios from 'axios';

const API_BASE_URL = 'http://localhost:8000/api';

// Configuración importante para CORS y cookies
const api = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    //'Content-Type': 'application/json',
    'Accept': 'application/json',
    'X-Requested-With': 'XMLHttpRequest',
  },
  withCredentials: true, // ¡ESTO ES CLAVE! Para enviar cookies
});

// Variable para controlar el token CSRF
let csrfTokenRetrieved = false;

// Función mejorada para obtener CSRF token
const getCsrfToken = async () => {
  if (!csrfTokenRetrieved) {
    try {
      console.log('🔐 Obteniendo token CSRF...');
      const response = await axios.get('http://localhost:8000/sanctum/csrf-cookie', {
        withCredentials: true // Importante aquí también
      });
      console.log('✅ Token CSRF obtenido exitosamente');
      csrfTokenRetrieved = true;
    } catch (error) {
      console.error('❌ Error obteniendo CSRF token:', error);
      throw error;
    }
  }
};

// Interceptor de request mejorado
api.interceptors.request.use(
  async (config) => {
    console.log(`📤 Enviando ${config.method?.toUpperCase()} a: ${config.url}`);
    
    // OBTENER CSRF TOKEN ANTES DE CUALQUIER POST/PUT/DELETE
    if (['post', 'put', 'patch', 'delete'].includes(config.method?.toLowerCase())) {
      console.log('🔄 Obteniendo CSRF token para request modificadora...');
      await getCsrfToken();
    }

    // Agregar token de autenticación si existe
    const token = localStorage.getItem('authToken');
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
      console.log('🔑 Agregando token de autenticación');
    }

    return config;
  },
  (error) => {
    console.error('❌ Error en interceptor de request:', error);
    return Promise.reject(error);
  }
);

// Interceptor de respuesta
api.interceptors.response.use(
  (response) => {
    console.log(`✅ Response ${response.status} de: ${response.config.url}`);
    return response;
  },
  (error) => {
    console.error(`❌ Error ${error.response?.status} en: ${error.config?.url}`, error.response?.data);
    
    if (error.response?.status === 401) {
      console.log('🚪 No autorizado, limpiando sesión...');
      localStorage.removeItem('authToken');
      localStorage.removeItem('user');
      window.location.href = '/login';
    }
    
    if (error.response?.status === 419) {
      console.log('🔄 CSRF token expirado, regenerando...');
      csrfTokenRetrieved = false;
      // Podríamos reintentar la request aquí si quieres
    }
    
    return Promise.reject(error);
  },

  
);

export default api;