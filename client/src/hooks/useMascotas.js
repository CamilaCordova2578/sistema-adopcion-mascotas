import { useState, useEffect } from 'react';
import { mascotasService } from '../services/mascotasService';

export const useMascotas = () => {
  const [mascotas, setMascotas] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  const [pagination, setPagination] = useState({
    current_page: 1,
    last_page: 1,
    per_page: 15,
    total: 0
  });

  const loadMascotas = async (newPage = 1, newFilters = {}) => {
    try {
      setLoading(true);
      setError(null);
      
      const params = {
        ...newFilters,
        page: newPage,
        per_page: 15
      };
      
      const response = await mascotasService.getAll(params);
      
      // Manejar el formato que retorna Laravel
      if (response.data && response.data.mascotas) {
        setMascotas(response.data.mascotas);
        
        // El backend retorna 'pagination' que es el objeto paginate completo
        if (response.data.pagination) {
          setPagination({
            current_page: response.data.pagination.current_page || 1,
            last_page: response.data.pagination.last_page || 1,
            per_page: response.data.pagination.per_page || 15,
            total: response.data.pagination.total || 0
          });
        }
      } else if (response.data && response.data.data) {
        // Formato alternativo con data
        setMascotas(response.data.data);
        if (response.data.meta) {
          setPagination({
            current_page: response.data.meta.current_page || 1,
            last_page: response.data.meta.last_page || 1,
            per_page: response.data.meta.per_page || 15,
            total: response.data.meta.total || 0
          });
        }
      }
      
    } catch (err) {
      setError(err.response?.data?.message || 'Error cargando mascotas');
      console.error('Error cargando mascotas:', err);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    loadMascotas(1, {});
  }, []);

  const createMascota = async (mascotaData) => {
    try {
      const response = await mascotasService.create(mascotaData);
      // Recargar en la página 1 después de crear
      await loadMascotas(1, {});
      return { success: true, data: response.data };
    } catch (error) {
      return { 
        success: false, 
        error: error.response?.data?.message || 'Error creando mascota' 
      };
    }
  };

  const updateMascota = async (id, mascotaData) => {
    try {
      const response = await mascotasService.update(id, mascotaData);
      await loadMascotas(pagination.current_page, {});
      return { success: true, data: response.data };
    } catch (error) {
      return { 
        success: false, 
        error: error.response?.data?.message || 'Error actualizando mascota' 
      };
    }
  };

  const deleteMascota = async (id) => {
    try {
      await mascotasService.delete(id);
      // Si eliminamos la última mascota de la página, retroceder una página
      const shouldGoToPreviousPage = 
        mascotas.length === 1 && 
        pagination.current_page > 1;
      
      const newPage = shouldGoToPreviousPage 
        ? pagination.current_page - 1 
        : pagination.current_page;
      
      await loadMascotas(newPage, {});
      return { success: true };
    } catch (error) {
      return { 
        success: false, 
        error: error.response?.data?.message || 'Error eliminando mascota' 
      };
    }
  };

  const changePage = async (newPage) => {
    await loadMascotas(newPage, {});
  };

  const applyFilters = async (newFilters) => {
    await loadMascotas(1, newFilters); // Siempre ir a página 1 al filtrar
  };

  return {
    mascotas,
    loading,
    error,
    pagination,
    createMascota,
    updateMascota,
    deleteMascota,
    refetch: loadMascotas,
    changePage,
    applyFilters
  };
};