import React from 'react';
import { BrowserRouter as Router, Routes, Route } from 'react-router-dom';
import { AuthProvider } from './context/AuthContext';
import Layout from './components/layout/Layout';
import ProtectedRoute from './components/common/ProtectedRoute';
import MascotasDisponibles from './pages/public/MascotasDisponibles';
import MascotaDetalleAdoptante from './pages/public/MascotaDetalleAdoptante';
import MascotaForm from './pages/mascotas/MascotaForm';
import TestUploadFoto from './components/test/TestUploadFoto';
import ReporteInventarioDisponible from './pages/reporte/ReporteInventarioDisponible';



// CSS
import './index.css';

// Páginas públicas
import Home from './pages/public/Home';
import Login from './pages/auth/Login';
import Register from './pages/auth/Register';
import MascotasList from './pages/mascotas/MascotasList';
import MascotaDetail from './pages/mascotas/MascotaDetail';

// Páginas protegidas
import Dashboard from './pages/mascotas/Dashboard';

function App() {
  return (
    <AuthProvider>
      <Router>
        <Layout>
          <Routes>
            {/* Rutas públicas */}
            <Route path="/" element={<Home />} />
            <Route path="/login" element={<Login />} />
            <Route path="/register" element={<Register />} />
            <Route path="/mascotas/disponibles" element={<MascotasDisponibles />} />
            <Route path="/mascotas/adoptante/:id" element={<MascotaDetalleAdoptante />} />
            // Agrega esta ruta en tu 
            <Route path="/test-upload" element={<TestUploadFoto />} />

            {/* Rutas protegidas */}
            <Route 
              path="/dashboard" 
              element={
                <ProtectedRoute>
                  <Dashboard />
                </ProtectedRoute>
              } 
            />

            <Route 
              path="/mascotas/lista" 
              element={
                <ProtectedRoute>
                  <MascotasList />
                </ProtectedRoute>
              } 
            />
            <Route 
              path="/mascotas/:id" 
              element={
                <ProtectedRoute>
                  <MascotaDetail />
                </ProtectedRoute>
              } 
            />

            <Route 
              path="/mascotas/nueva" 
              element={
                <ProtectedRoute>
                  <MascotaForm mode="create" />
                </ProtectedRoute>
              } 
            />
            <Route 
              path="/mascotas/editar/:id" 
              element={
                <ProtectedRoute>
                  <MascotaForm mode="edit" />
                </ProtectedRoute>
              } 
            />

            <Route path="/reportes/inventario-disponible" 
              element={
                <ProtectedRoute> 
                <ReporteInventarioDisponible /> 
                </ProtectedRoute>} 
            />
          </Routes>
        </Layout>
      </Router>
    </AuthProvider>
  );
}

export default App;