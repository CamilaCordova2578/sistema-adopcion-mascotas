import React, { useState, useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { mascotasService } from '../../services/mascotasService';
import { ubicacionesService } from '../../services/ubicacionesService';

const MascotaForm = ({ mode = 'create' }) => {
  const { id } = useParams();
  const navigate = useNavigate();
  
  const [formData, setFormData] = useState({
    foto: null,
    nombre: '',
    raza: '',
    genero: '',
    tipo: '',
    chip: '',
    id_ubicacion: ''
  });
  
  const [previewUrl, setPreviewUrl] = useState('');
  const [ubicaciones, setUbicaciones] = useState([]);
  const [loading, setLoading] = useState(false);
  const [loadingUbicaciones, setLoadingUbicaciones] = useState(true);
  const [error, setError] = useState(null);
  const [success, setSuccess] = useState(null);
  const [errors, setErrors] = useState({});
  const [touched, setTouched] = useState({});
  const [removeFoto, setRemoveFoto] = useState(false);

  useEffect(() => {
    loadUbicaciones();
    
    if (mode === 'edit' && id) {
      loadMascota();
    }
    // Cleanup function for object URL
    return () => {
        if (previewUrl && previewUrl.startsWith('blob:')) {
            URL.revokeObjectURL(previewUrl);
        }
    };
  }, [mode, id]);

  const loadUbicaciones = async () => {
    try {
      setLoadingUbicaciones(true);
      const response = await ubicacionesService.getDisponibles();
      setUbicaciones(response.data.ubicaciones || response.data);
    } catch (err) {
      console.error('Error cargando ubicaciones:', err);
      setError('Error al cargar las ubicaciones disponibles');
    } finally {
      setLoadingUbicaciones(false);
    }
  };

  const loadMascota = async () => {
    try {
      setLoading(true);
      const response = await mascotasService.getById(id);
      const mascota = response.data.mascota;
      
      setFormData({
        foto: null, // Always set to null initially when loading, the actual file is added via handleFileChange
        nombre: mascota.nombre || '',
        raza: mascota.raza || '',
        genero: mascota.genero || '',
        tipo: mascota.tipo || '',
        chip: mascota.chip || '',
        id_ubicacion: mascota.ultimoMovimiento?.id_ubicacion || ''
      });

      if (mascota.foto) {
        setPreviewUrl(mascota.foto);
      }
    } catch (err) {
      console.error('Error cargando mascota:', err);
      setError('Error al cargar la información de la mascota');
    } finally {
      setLoading(false);
    }
  };

  const handleFileChange = (e) => {
    const file = e.target.files[0];
    if (file) {
      const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
      if (!validTypes.includes(file.type)) {
        setErrors(prev => ({
          ...prev,
          foto: 'Solo se permiten imágenes JPEG, PNG, JPG o GIF'
        }));
        return;
      }

      if (file.size > 2 * 1024 * 1024) {
        setErrors(prev => ({
          ...prev,
          foto: 'La imagen no debe superar los 2MB'
        }));
        return;
      }

      setFormData(prev => ({
        ...prev,
        foto: file
      }));

      const objectUrl = URL.createObjectURL(file);
      setPreviewUrl(objectUrl);
      setRemoveFoto(false); // Si sube nueva foto, no eliminar la existente
      setErrors(prev => ({ ...prev, foto: '' }));
    }
  };

  const handleChange = (e) => {
    const { name, value } = e.target;
    setFormData(prev => ({
      ...prev,
      [name]: value
    }));

    if (touched[name]) {
      validateField(name, value);
    }
  };

  const handleBlur = (e) => {
    const { name, value } = e.target;
    setTouched(prev => ({ ...prev, [name]: true }));
    validateField(name, value);
  };

  const validateField = (name, value) => {
    let error = '';

    switch (name) {
      case 'nombre':
        if (!value.trim()) error = 'El nombre es obligatorio';
        else if (value.length < 2) error = 'El nombre debe tener al menos 2 caracteres';
        break;
      case 'raza':
        if (!value.trim()) error = 'La raza es obligatoria';
        break;
      case 'tipo':
        if (!value) error = 'El tipo es obligatorio';
        break;
      case 'genero':
        if (!value) error = 'El género es obligatorio';
        break;
      case 'id_ubicacion':
        if (!value) error = 'La ubicación inicial es obligatoria';
        break;
      case 'chip':
        if (value && !/^[A-Z0-9]{1,15}$/.test(value)) {
          error = 'El chip debe contener solo letras mayúsculas y números (máx. 15 caracteres)';
        }
        break;
      default:
        break;
    }

    setErrors(prev => ({
      ...prev,
      [name]: error
    }));

    return !error;
  };

  const validateForm = () => {
    const newErrors = {};
    let isValid = true;

    if (!formData.nombre.trim()) {
      newErrors.nombre = 'El nombre es obligatorio';
      isValid = false;
    }
    if (!formData.raza.trim()) {
      newErrors.raza = 'La raza es obligatoria';
      isValid = false;
    }
    if (!formData.tipo) {
      newErrors.tipo = 'El tipo es obligatorio';
      isValid = false;
    }
    if (!formData.genero) {
      newErrors.genero = 'El género es obligatorio';
      isValid = false;
    }
    if (!formData.id_ubicacion) {
      newErrors.id_ubicacion = 'La ubicación inicial es obligatoria';
      isValid = false;
    }

    if (formData.chip && !/^[A-Z0-9]{1,15}$/.test(formData.chip)) {
      newErrors.chip = 'El chip debe contener solo letras mayúsculas y números (máx. 15 caracteres)';
      isValid = false;
    }

    setErrors(newErrors);
    return isValid;
  };

 const handleSubmit = async (e) => {
    e.preventDefault();
    
    // ... (Tu lógica de touched/validation es correcta aquí) ...
    const allTouched = Object.keys(formData).reduce((acc, key) => {
      acc[key] = true;
      return acc;
    }, {});
    setTouched(allTouched);

    if (!validateForm()) {
      setError('Por favor, corrige los errores en el formulario');
      return;
    }

    try {
        setLoading(true);
        setError(null);
        setSuccess(null);

        // 1. Crear el objeto FormData
        const submitData = new FormData();
        
        // 2. Agregar todos los campos de texto
        // Iteramos sobre todos los campos del state, excluyendo el archivo si está vacío
        Object.keys(formData).forEach(key => {
            if (key !== 'foto' && formData[key] !== null && formData[key] !== '') {
                submitData.append(key, formData[key]);
            }
        });
        
        // 3. Agregar el archivo de la foto solo si existe y es un objeto File
        if (formData.foto instanceof File) {
            // ✅ CLAVE: Usamos 'foto' como KEY, que es lo que Laravel espera
            submitData.append('foto', formData.foto);
        }

        // 4. Lógica de Edición/Remoción de Foto (Necesario para el Backend en modo PUT)
        let method = 'POST'; // Por defecto para CREATE
        if (mode === 'edit') {
            method = 'POST'; // Usamos POST en la petición HTTP real...
            submitData.append('_method', 'PUT'); // ...pero simulamos PUT para Laravel
            
            // Si el usuario marcó para eliminar la foto, enviamos la bandera
            if (removeFoto) {
                submitData.append('remove_foto', 'true');
            }
        }

        let response;
        if (mode === 'create') {
            response = await mascotasService.create(submitData);
            setSuccess('Mascota registrada exitosamente');
        } else {
            response = await mascotasService.update(id, submitData);
            setSuccess('Mascota actualizada exitosamente');
        }

        setTimeout(() => {
            navigate('/mascotas/lista');
        }, 2000);

    } catch (err) {
        // ... (Tu lógica de manejo de errores del servidor es correcta) ...
        console.error('Error guardando mascota:', err);
        
        if (err.response?.data?.errors) {
            const serverErrors = err.response.data.errors;
            const formattedErrors = {};
            
            Object.keys(serverErrors).forEach(key => {
              formattedErrors[key] = serverErrors[key][0];
            });
            
            setErrors(formattedErrors);
            setError('Por favor, corrige los errores en el formulario');
        } else {
            setError(err.response?.data?.message || 'Error al guardar la mascota');
        }

    } finally {
        setLoading(false);
    }
};


  const handleRemovePhoto = () => {
    setFormData(prev => ({ ...prev, foto: null }));
    setPreviewUrl('');
    setRemoveFoto(true);
    if (previewUrl.startsWith('blob:')) {
      URL.revokeObjectURL(previewUrl);
    }
  };

  const handleReset = () => {
    setFormData({
      foto: null,
      nombre: '',
      raza: '',
      genero: '',
      tipo: '',
      chip: '',
      id_ubicacion: ''
    });
    setPreviewUrl('');
    setRemoveFoto(false);
    setErrors({});
    setTouched({});
    setError(null);
    setSuccess(null);
  };

  if (loading && mode === 'edit') {
    return (
      <div className="min-h-screen bg-gray-50 py-8">
        <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center py-12">
            <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mx-auto"></div>
            <p className="text-gray-600 mt-4">Cargando información de la mascota...</p>
          </div>
        </div>
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-gray-50 py-8">
      <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="mb-8">
          <h1 className="text-3xl font-bold text-gray-900">
            {mode === 'create' ? 'Registrar Nueva Mascota' : 'Editar Mascota'}
          </h1>
          <p className="text-gray-600 mt-2">
            {mode === 'create' 
              ? 'Completa el formulario para registrar una nueva mascota en el sistema'
              : 'Modifica la información de la mascota'
            }
          </p>
        </div>

        {error && (
          <div className="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
            <div className="flex items-center">
              <div className="text-red-500 mr-3">
                <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                  <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clipRule="evenodd" />
                </svg>
              </div>
              <p className="text-red-800">{error}</p>
            </div>
          </div>
        )}

        {success && (
          <div className="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
            <div className="flex items-center">
              <div className="text-green-500 mr-3">
                <svg className="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                  <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                </svg>
              </div>
              <p className="text-green-800">{success}</p>
            </div>
          </div>
        )}

        <div className="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
          <form onSubmit={handleSubmit} className="p-6 md:p-8">
            <div className="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
              {/* Columna 1 - Información básica */}
              <div className="space-y-6">
                <h2 className="text-xl font-semibold text-gray-900 border-b pb-2">
                  Información Básica
                </h2>

                {/* Foto */}
                <div>
                  <label htmlFor="foto" className="block text-sm font-medium text-gray-700 mb-2">
                    Foto de la Mascota
                  </label>
                  
                  {previewUrl && (
                    <div className="mb-4">
                      <div className="relative inline-block">
                        <img
                          src={previewUrl}
                          alt="Preview"
                          className="h-32 w-32 object-cover rounded-lg border border-gray-300"
                        />
                        <button
                          type="button"
                          onClick={handleRemovePhoto}
                          className="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600"
                          title="Eliminar foto"
                        >
                          <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M6 18L18 6M6 6l12 12" />
                          </svg>
                        </button>
                      </div>
                      {mode === 'edit' && (
                        <p className="text-xs text-gray-500 mt-1">
                          Al eliminar la foto, se removerá permanentemente
                        </p>
                      )}
                    </div>
                  )}

                  <div className={`border-2 border-dashed rounded-lg p-4 text-center ${
                    errors.foto ? 'border-red-300 bg-red-50' : 'border-gray-300 hover:border-gray-400'
                  }`}>
                    <input
                      type="file"
                      id="foto"
                      name="foto"
                      onChange={handleFileChange}
                      accept="image/jpeg,image/png,image/jpg,image/gif"
                      className="hidden"
                    />
                    <label htmlFor="foto" className="cursor-pointer">
                      <svg className="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" />
                      </svg>
                      <div className="mt-2">
                        <span className="text-sm font-medium text-gray-900">Seleccionar imagen</span>
                        <p className="text-xs text-gray-500">PNG, JPG, GIF hasta 2MB</p>
                      </div>
                    </label>
                  </div>
                  
                  {errors.foto && (
                    <p className="mt-1 text-sm text-red-600">{errors.foto}</p>
                  )}
                </div>

                {/* Nombre */}
                <div>
                  <label htmlFor="nombre" className="block text-sm font-medium text-gray-700 mb-2">
                    Nombre <span className="text-red-500">*</span>
                  </label>
                  <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    value={formData.nombre}
                    onChange={handleChange}
                    onBlur={handleBlur}
                    required
                    className={`w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 ${
                      errors.nombre ? 'border-red-500' : 'border-gray-300'
                    }`}
                    placeholder="Ej: Max, Luna, etc."
                  />
                  {errors.nombre && (
                    <p className="mt-1 text-sm text-red-600">{errors.nombre}</p>
                  )}
                </div>

                {/* Raza */}
                <div>
                  <label htmlFor="raza" className="block text-sm font-medium text-gray-700 mb-2">
                    Raza <span className="text-red-500">*</span>
                  </label>
                  <input
                    type="text"
                    id="raza"
                    name="raza"
                    value={formData.raza}
                    onChange={handleChange}
                    onBlur={handleBlur}
                    required
                    className={`w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 ${
                      errors.raza ? 'border-red-500' : 'border-gray-300'
                    }`}
                    placeholder="Ej: Mestizo, Golden Retriever, etc."
                  />
                  {errors.raza && (
                    <p className="mt-1 text-sm text-red-600">{errors.raza}</p>
                  )}
                </div>
              </div>

              {/* Columna 2 - Información adicional */}
              <div className="space-y-6">
                <h2 className="text-xl font-semibold text-gray-900 border-b pb-2">
                  Información Adicional
                </h2>

                {/* Tipo */}
                <div>
                  <label htmlFor="tipo" className="block text-sm font-medium text-gray-700 mb-2">
                    Tipo <span className="text-red-500">*</span>
                  </label>
                  <select
                    id="tipo"
                    name="tipo"
                    value={formData.tipo}
                    onChange={handleChange}
                    onBlur={handleBlur}
                    required
                    className={`w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 ${
                      errors.tipo ? 'border-red-500' : 'border-gray-300'
                    }`}
                  >
                    <option value="">Selecciona un tipo</option>
                    <option value="perro">Perro</option>
                    <option value="gato">Gato</option>
                    <option value="ave">Ave</option>
                    <option value="otro">Otro</option>
                  </select>
                  {errors.tipo && (
                    <p className="mt-1 text-sm text-red-600">{errors.tipo}</p>
                  )}
                </div>

                {/* Género */}
                <div>
                  <label htmlFor="genero" className="block text-sm font-medium text-gray-700 mb-2">
                    Género <span className="text-red-500">*</span>
                  </label>
                  <select
                    id="genero"
                    name="genero"
                    value={formData.genero}
                    onChange={handleChange}
                    onBlur={handleBlur}
                    required
                    className={`w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 ${
                      errors.genero ? 'border-red-500' : 'border-gray-300'
                    }`}
                  >
                    <option value="">Selecciona un género</option>
                    <option value="macho">Macho</option>
                    <option value="hembra">Hembra</option>
                  </select>
                  {errors.genero && (
                    <p className="mt-1 text-sm text-red-600">{errors.genero}</p>
                  )}
                </div>

                {/* Chip */}
                <div>
                  <label htmlFor="chip" className="block text-sm font-medium text-gray-700 mb-2">
                    Número de Chip
                  </label>
                  <input
                    type="text"
                    id="chip"
                    name="chip"
                    value={formData.chip}
                    onChange={handleChange}
                    onBlur={handleBlur}
                    className={`w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 ${
                      errors.chip ? 'border-red-500' : 'border-gray-300'
                    }`}
                    placeholder="Ej: CHIP123456789"
                    maxLength={15}
                  />
                  {errors.chip && (
                    <p className="mt-1 text-sm text-red-600">{errors.chip}</p>
                  )}
                  <p className="mt-1 text-xs text-gray-500">
                    Opcional. Número de identificación por chip
                  </p>
                </div>

                {/* Ubicación inicial */}
                <div>
                  <label htmlFor="id_ubicacion" className="block text-sm font-medium text-gray-700 mb-2">
                    Ubicación Inicial <span className="text-red-500">*</span>
                  </label>
                  <select
                    id="id_ubicacion"
                    name="id_ubicacion"
                    value={formData.id_ubicacion}
                    onChange={handleChange}
                    onBlur={handleBlur}
                    required
                    disabled={loadingUbicaciones}
                    className={`w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 ${
                      errors.id_ubicacion ? 'border-red-500' : 'border-gray-300'
                    } ${loadingUbicaciones ? 'bg-gray-100' : ''}`}
                  >
                    <option value="">{loadingUbicaciones ? 'Cargando ubicaciones...' : 'Selecciona una ubicación'}</option>
                    {ubicaciones.map(ubicacion => (
                      <option key={ubicacion.id_ubicacion} value={ubicacion.id_ubicacion}>
                        {ubicacion.nombre_recinto} - {ubicacion.tipo_ubicacion}
                      </option>
                    ))}
                  </select>
                  {errors.id_ubicacion && (
                    <p className="mt-1 text-sm text-red-600">{errors.id_ubicacion}</p>
                  )}
                  {loadingUbicaciones && (
                    <p className="mt-1 text-xs text-gray-500">Cargando ubicaciones disponibles...</p>
                  )}
                </div>
              </div>
            </div>

            {/* Botones de acción */}
            <div className="mt-8 pt-6 border-t border-gray-200 flex flex-col sm:flex-row justify-end space-y-3 sm:space-y-0 sm:space-x-4">
              <button
                type="button"
                onClick={handleReset}
                className="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium"
              >
                Limpiar Formulario
              </button>
              
              <button
                type="button"
                onClick={() => navigate('/mascotas/lista')}
                className="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium"
              >
                Cancelar
              </button>
              
              <button
                type="submit"
                disabled={loading}
                className="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium disabled:opacity-50 disabled:cursor-not-allowed"
              >
                {loading ? (
                  <span className="flex items-center">
                    <svg className="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                      <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                      <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    {mode === 'create' ? 'Registrando...' : 'Actualizando...'}
                  </span>
                ) : (
                  mode === 'create' ? 'Registrar Mascota' : 'Actualizar Mascota'
                )}
              </button>
            </div>
          </form>
        </div>

        <div className="mt-8 bg-blue-50 rounded-xl p-6 border border-blue-200">
          <h3 className="font-semibold text-gray-900 mb-3">💡 Información importante</h3>
          <ul className="text-sm text-gray-700 space-y-2">
            <li>• Todos los campos marcados con <span className="text-red-500">*</span> son obligatorios</li>
            <li>• La mascota será asignada automáticamente a tu cuidado</li>
            <li>• Se creará un movimiento de ingreso automáticamente</li>
            <li>• La ubicación inicial determinará dónde se alojará la mascota</li>
            <li>• El número de chip debe ser único en el sistema</li>
            <li>• Las imágenes deben ser JPEG, PNG o GIF y no superar 2MB</li>
            {mode === 'edit' && (
              <li>• Puedes eliminar la foto actual usando el botón de eliminar</li>
            )}
          </ul>
        </div>
      </div>
    </div>
  );
};

export default MascotaForm;