import api from './api';

export const authService = {
  register: async (userData) => {
    console.log('Enviando datos de registro:', userData);
    
    const registerData = {
      nombre: userData.nombre,
      paterno: userData.paterno,
      materno: userData.materno,
      ci: userData.ci || '',
      telefono: userData.telefono || '',
      direccion: userData.direccion || '',
      email: userData.email,
      password: userData.password,
      password_confirmation: userData.password_confirmation,
      rol: userData.rol
    };
    
    try {
      const response = await api.post('/register', registerData);
      console.log('Registro exitoso:', response.data);
      return response.data;
    } catch (error) {
      console.error('Error en registro:', error.response?.data);
      throw error;
    }
  },

  // Por ahora solo registro, después agregamos login
  login: async (credentials) => {
  console.log('📤 Enviando credenciales de login:', { 
    email: credentials.email, 
    password: '***' // No loguear la contraseña real
  });
  
  try {
    const response = await api.post('/login', credentials);
    console.log('✅ Respuesta del login:', response.data);
    return response.data;
  } catch (error) {
    console.error('❌ Error en servicio de login:', {
      status: error.response?.status,
      data: error.response?.data,
      message: error.message
    });
    throw error;
  }
},
  
  logout: async () => {
    const response = await api.post('/logout');
    return response.data;
  },
  
  getCurrentUser: async () => {
    const response = await api.get('/user');
    return response.data;
  }
  

  
};