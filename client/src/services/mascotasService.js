import api from './api';

export const mascotasService = {
  // Obtener todas las mascotas (protegido - solo cuidadores/admin)
  getAll: (params = {}) => api.get('/mascotas', { params }),
  
  // Obtener mascotas disponibles (público)
  getDisponibles: (filters = {}) => {
    const params = new URLSearchParams();
    if (filters.tipo) params.append('tipo', filters.tipo);
    if (filters.genero) params.append('genero', filters.genero);
    
    return api.get(`/mascotas/disponibles?${params.toString()}`);
  },
  
   // Obtener detalles para adoptante
  getForAdoptante: async (id) => {
    const response = await api.get(`/mascotas/adoptante/${id}`);
    return response;
  },

  // Obtener detalles completos (para cuidadores)
  getById: async (id) => {
    const response = await api.get(`/mascotas/${id}`);
    return response;
  },

  // Obtener historial completo (para cuidadores)
  getHistorial: async (id) => {
    const response = await api.get(`/mascotas/${id}/historial`);
    return response;
  },
  // Obtener una mascota específica
  getById: (id) => api.get(`/mascotas/${id}`),
  
  // Obtener historial de mascota
  getHistorial: (id) => api.get(`/mascotas/${id}/historial`),
  
  // Crear mascota (solo cuidador/admin)
  create: (mascotaData) => api.post('/mascotas', mascotaData),
  
  // Actualizar mascota (solo cuidador/admin)
  update: (id, mascotaData) => api.post(`/mascotas/${id}`, mascotaData),
  
  // Eliminar mascota (solo admin)
  delete: (id) => api.delete(`/mascotas/${id}`)
};