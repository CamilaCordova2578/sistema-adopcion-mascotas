// services/ubicacionesService.js
import api from './api';

export const ubicacionesService = {
  // Obtener todas las ubicaciones
  getAll: (params = {}) => api.get('/ubicaciones', { params }),
  
  // Obtener ubicaciones disponibles
  getDisponibles: () => api.get('/ubicaciones/disponibles'),
  
  // Obtener ubicación por ID
  getById: (id) => api.get(`/ubicaciones/${id}`)
};