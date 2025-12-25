import { useAuth } from '../context/AuthContext';

export const useRoles = () => {
  const { user } = useAuth();

  const isCuidador = user?.roles?.includes('cuidador') || user?.rol === 'cuidador';
  const isAdmin = user?.roles?.includes('admin') || user?.rol === 'admin';
  const isVeterinario = user?.roles?.includes('veterinario') || user?.rol === 'veterinario';
  const isAdoptante = user?.roles?.includes('adoptante') || user?.rol === 'adoptante';

  const canManageMascotas = isCuidador || isAdmin;
  const canManageConsultas = isVeterinario || isAdmin;
  const canAdoptar = isAdoptante;
  const canDeleteMascotas = isAdmin || isCuidador; // Solo admin puede eliminar

  return {
    isCuidador,
    isAdmin, 
    isVeterinario,
    isAdoptante,
    canManageMascotas,
    canManageConsultas,
    canAdoptar,
    canDeleteMascotas
  };
};