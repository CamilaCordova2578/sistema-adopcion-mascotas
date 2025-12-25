import React, { useState } from 'react';
import { fotoService } from '../../services/fotoService';

const TestUploadFoto = () => {
  const [foto, setFoto] = useState(null);
  const [previewUrl, setPreviewUrl] = useState('');
  const [testText, setTestText] = useState('');
  const [loading, setLoading] = useState(false);
  const [result, setResult] = useState(null);
  const [error, setError] = useState(null);

  const handleFileChange = (e) => {
    const file = e.target.files[0];
    
    console.log('📸 Archivo seleccionado:', {
      nombre: file?.name,
      tipo: file?.type,
      tamaño: file?.size,
      esFile: file instanceof File
    });

    if (file) {
      setFoto(file);
      
      // Crear preview
      const objectUrl = URL.createObjectURL(file);
      setPreviewUrl(objectUrl);
      setError(null);
    }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    
    if (!foto) {
      setError('Por favor selecciona una foto');
      return;
    }

    try {
      setLoading(true);
      setError(null);
      setResult(null);

      const formData = new FormData();
      formData.append('foto', foto);
      formData.append('test_text', testText);

      console.log('🚀 Enviando FormData...');
      
      const response = await fotoService.subirFoto(formData);
      
      setResult({
        success: true,
        data: response.data
      });
      
      console.log('🎉 ÉXITO - Respuesta del servidor:', response.data);

    } catch (err) {
      console.error('💥 ERROR - Detalles:', err.response?.data);
      
      setResult({
        success: false,
        error: err.response?.data
      });
      
      setError(err.response?.data?.message || 'Error al subir la foto');
    } finally {
      setLoading(false);
    }
  };

  const handleReset = () => {
    setFoto(null);
    setPreviewUrl('');
    setTestText('');
    setResult(null);
    setError(null);
    
    if (previewUrl) {
      URL.revokeObjectURL(previewUrl);
    }
  };

  return (
    <div className="min-h-screen bg-gray-50 py-8">
      <div className="max-w-2xl mx-auto px-4">
        <div className="bg-white rounded-xl shadow-lg border border-gray-200 p-6">
          <h1 className="text-2xl font-bold text-gray-900 mb-6">
            🧪 Test: Subir Foto
          </h1>

          <form onSubmit={handleSubmit} className="space-y-6">
            {/* Campo de texto de prueba */}
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-2">
                Texto de prueba (opcional)
              </label>
              <input
                type="text"
                value={testText}
                onChange={(e) => setTestText(e.target.value)}
                className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Texto para probar junto con la foto..."
              />
            </div>

            {/* Selector de archivo */}
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-2">
                Seleccionar Foto *
              </label>
              
              {previewUrl && (
                <div className="mb-4">
                  <img
                    src={previewUrl}
                    alt="Preview"
                    className="h-32 w-32 object-cover rounded-lg border border-gray-300"
                  />
                </div>
              )}

              <div className="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-gray-400">
                <input
                  type="file"
                  onChange={handleFileChange}
                  accept="image/jpeg,image/png,image/jpg,image/gif"
                  className="hidden"
                  id="fotoInput"
                />
                <label htmlFor="fotoInput" className="cursor-pointer">
                  <svg className="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" />
                  </svg>
                  <div className="mt-2">
                    <span className="text-sm font-medium text-gray-900">
                      {foto ? `Seleccionado: ${foto.name}` : 'Seleccionar imagen'}
                    </span>
                    <p className="text-xs text-gray-500">PNG, JPG, GIF hasta 2MB</p>
                  </div>
                </label>
              </div>
            </div>

            {/* Botones */}
            <div className="flex space-x-4">
              <button
                type="button"
                onClick={handleReset}
                className="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium"
              >
                Limpiar
              </button>
              
              <button
                type="submit"
                disabled={loading || !foto}
                className="flex-1 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium disabled:opacity-50 disabled:cursor-not-allowed"
              >
                {loading ? (
                  <span className="flex items-center justify-center">
                    <svg className="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                      <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                      <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Subiendo...
                  </span>
                ) : (
                  '📤 Subir Foto de Prueba'
                )}
              </button>
            </div>
          </form>

          {/* Resultados */}
          {error && (
            <div className="mt-6 bg-red-50 border border-red-200 rounded-lg p-4">
              <div className="flex items-center">
                <div className="text-red-500 mr-3">❌</div>
                <p className="text-red-800">{error}</p>
              </div>
            </div>
          )}

          {result && (
            <div className={`mt-6 rounded-lg p-4 ${
              result.success ? 'bg-green-50 border border-green-200' : 'bg-yellow-50 border border-yellow-200'
            }`}>
              <div className="flex items-center">
                <div className={`mr-3 ${result.success ? 'text-green-500' : 'text-yellow-500'}`}>
                  {result.success ? '✅' : '⚠️'}
                </div>
                <div>
                  <p className={`font-medium ${result.success ? 'text-green-800' : 'text-yellow-800'}`}>
                    {result.success ? '¡Foto subida exitosamente!' : 'Error en la subida'}
                  </p>
                  <pre className="mt-2 text-sm overflow-auto">
                    {JSON.stringify(result.success ? result.data : result.error, null, 2)}
                  </pre>
                </div>
              </div>
            </div>
          )}
        </div>

        {/* Información de debug */}
        <div className="mt-6 bg-blue-50 rounded-lg p-4 border border-blue-200">
          <h3 className="font-semibold text-gray-900 mb-2">🔍 Información de Debug</h3>
          <div className="text-sm text-gray-700 space-y-1">
            <p>• Endpoint: <code>POST /api/test/subir-foto</code></p>
            <p>• Token disponible: <code>{localStorage.getItem('token') ? '✅ SÍ' : '❌ NO'}</code></p>
            <p>• Foto seleccionada: <code>{foto ? `${foto.name} (${foto.size} bytes)` : 'Ninguna'}</code></p>
          </div>
        </div>
      </div>
    </div>
  );
};

export default TestUploadFoto;