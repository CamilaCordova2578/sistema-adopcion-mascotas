import axios from 'axios';

const apiFile = axios.create({
  baseURL: 'http://localhost:8000/api',
  timeout: 30000,
});

// Interceptor SIMPLIFICADO - solo token SIN redirección automática
apiFile.interceptors.request.use(
  (config) => {
    console.log('🔄 [apiFile] Preparando request...');
    
    // Buscar token en múltiples ubicaciones
    const token = 
      localStorage.getItem('token') ||
      localStorage.getItem('authToken') ||
      sessionStorage.getItem('token') ||
      sessionStorage.getItem('authToken');
    
    console.log('🔍 Token encontrado:', token ? '✅ SÍ' : '❌ NO');
    
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
      console.log('🔑 Token agregado');
    } else {
      console.warn('⚠️ No se encontró token de autenticación');
    }

    // Para FormData, dejar que el navegador establezca el Content-Type
    if (config.data instanceof FormData) {
      delete config.headers['Content-Type'];
    }
    
    return config;
  }
);

// Interceptor para response - SIN redirección automática
apiFile.interceptors.response.use(
  (response) => {
    console.log('✅ [apiFile] Response exitosa');
    return response;
  },
  (error) => {
    console.error('❌ [apiFile] Error en response:', {
      status: error.response?.status,
      message: error.response?.data?.message
    });
    
    // ❌ QUITAMOS la redirección automática
    // if (error.response?.status === 401) {
    //   console.warn('🔐 Sesión expirada');
    //   window.location.href = '/login';
    // }
    
    return Promise.reject(error);
  }
);

export default apiFile;