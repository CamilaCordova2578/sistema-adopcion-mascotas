import apiFile from './apiFile'; // ✅ Nueva instancia para archivos

export const mascotasFileService = {
  create: async (formData) => {
    console.log('🔄 [FileService] Enviando CREATE con FormData');
    
    console.log('📦 Contenido del FormData:');
    for (let pair of formData.entries()) {
      console.log(`  ${pair[0]}:`, pair[1] instanceof File ? `[File: ${pair[1].name}]` : pair[1]);
    }

    try {
      const response = await apiFile.post('/mascotas', formData);
      console.log('✅ [FileService] CREATE exitoso');
      return response;
    } catch (error) {
      console.error('❌ [FileService] Error en CREATE:', error.response?.data);
      throw error;
    }
  },

  update: async (id, formData) => {
    console.log(`🔄 [FileService] Enviando UPDATE para mascota ${id}`);
    
    console.log('📦 Contenido del FormData:');
    for (let pair of formData.entries()) {
      console.log(`  ${pair[0]}:`, pair[1] instanceof File ? `[File: ${pair[1].name}]` : pair[1]);
    }

    try {
      // ✅ Usar PUT con la nueva instancia
      const response = await apiFile.put(`/mascotas/${id}`, formData);
      console.log('✅ [FileService] UPDATE exitoso');
      return response;
    } catch (error) {
      console.error('❌ [FileService] Error en UPDATE:', error.response?.data);
      throw error;
    }
  }
};