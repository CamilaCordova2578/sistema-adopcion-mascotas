import { useState } from 'react';
import { reportesService } from '../services/reportesService';

export const useReportes = () => {
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);

  const getInventarioDisponible = async () => {
    try {
      setLoading(true);
      setError(null);
      const response = await reportesService.getInventarioDisponible();
      return { 
        success: true, 
        data: response.data.data,
        meta: response.data.meta
      };
    } catch (err) {
      const errorMsg = err.response?.data?.message || 'Error cargando reporte de inventario';
      setError(errorMsg);
      return { success: false, error: errorMsg };
    } finally {
      setLoading(false);
    }
  };

  return {
    loading,
    error,
    getInventarioDisponible
  };
};