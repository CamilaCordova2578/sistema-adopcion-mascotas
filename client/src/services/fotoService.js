import apiFile from './apiFile';

export const fotoService = {
  /**
   * Subir foto de prueba
   */
  subirFoto: async (formData) => {
    console.log('🔄 [FotoService] Subiendo foto...');
    
    // Debug: verificar contenido del FormData
    console.log('📦 Contenido del FormData:');
    for (let pair of formData.entries()) {
      console.log(`  ${pair[0]}:`, pair[1] instanceof File ? 
        `[File: ${pair[1].name}, type: ${pair[1].type}, size: ${pair[1].size} bytes]` : 
        pair[1]
      );
    }

    try {
      const response = await apiFile.post('/test/subir-foto', formData);
      console.log('✅ [FotoService] Foto subida exitosamente');
      return response;
    } catch (error) {
      console.error('❌ [FotoService] Error al subir foto:', error.response?.data);
      throw error;
    }
  },

  /**
   * Eliminar foto de prueba
   */
  eliminarFoto: async (path) => {
    try {
      const response = await apiFile.delete('/test/eliminar-foto', { data: { path } });
      console.log('✅ [FotoService] Foto eliminada');
      return response;
    } catch (error) {
      console.error('❌ [FotoService] Error al eliminar foto:', error.response?.data);
      throw error;
    }
  }
};