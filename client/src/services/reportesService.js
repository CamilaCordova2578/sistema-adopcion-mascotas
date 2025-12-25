import api from './api';

export const reportesService = {
  getInventarioDisponible() {
    return api.get('/reportes/inventario-disponible');
  }
};