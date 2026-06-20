<template>
  <div class="contenedor">
    <h1>🎓 Gestión de Alumnos</h1>

    <Mensaje :texto="mensaje.texto" :tipo="mensaje.tipo" @cerrar="mensaje.texto = ''" />

    <FiltrosAcordeon :cursos="cursos" @filtrar="aplicarFiltros" @buscar-curso="buscarCursos" />

<AlumnoForm
  ref="formAlumno"
  :cursos="cursos"
  :alumno-editar="alumnoEditar"
  @guardar="guardarAlumno"
  @buscar-curso="buscarCursos"
  @cancelar="alumnoEditar = null"
/>

    <div class="toggle-vista">
      <button :class="{ activo: vista === 'tabla' }" @click="vista = 'tabla'">📋 Tabla</button>
      <button :class="{ activo: vista === 'arbol' }" @click="irAVistaArbol">🌳 Árbol (cursos → alumnos)</button>
    </div>

    <AlumnoTable v-if="vista === 'tabla'" :alumnos="alumnos" @editar="editarAlumno" @eliminar="eliminarAlumno" />
    <ArbolCursos v-else :cursos="arbol" />
  </div>
</template>

<script>
import axios from 'axios';
import Mensaje from './Mensaje.vue';
import FiltrosAcordeon from './FiltrosAcordeon.vue';
import AlumnoForm from './AlumnoForm.vue';
import AlumnoTable from './AlumnoTable.vue';
import ArbolCursos from './ArbolCursos.vue';

export default {
  components: { Mensaje, FiltrosAcordeon, AlumnoForm, AlumnoTable, ArbolCursos },
  data() {
    return {
      alumnos: [],
      cursos: [],
      arbol: [],
      vista: 'tabla',
      alumnoEditar: null,
      mensaje: { texto: '', tipo: 'exito' },
      filtrosActuales: {},
    };
  },
  mounted() {
    this.buscarCursos('');
    this.cargarAlumnos();
  },
  methods: {
    async cargarAlumnos(filtros = {}) {
      const { data } = await axios.get('/api/alumnos', { params: filtros });
      this.alumnos = data;
    },
    async cargarArbol() {
      const { data } = await axios.get('/api/cursos/arbol');
      this.arbol = data;
    },
    irAVistaArbol() {
      this.vista = 'arbol';
      this.cargarArbol();
    },
    async buscarCursos(texto) {
      const { data } = await axios.get('/api/cursos', { params: { search: texto } });
      this.cursos = data;
    },
    aplicarFiltros(filtros) {
      this.filtrosActuales = filtros;
      this.cargarAlumnos(filtros);
    },
    async guardarAlumno(form) {
      try {
        let data;
        if (form.id) {
          ({ data } = await axios.put(`/api/alumnos/${form.id}`, form));
        } else {
          ({ data } = await axios.post('/api/alumnos', form));
        }
        this.mostrarMensaje(data.message, 'exito');
        this.alumnoEditar = null;
        this.$refs.formAlumno.resetear();
        this.cargarAlumnos(this.filtrosActuales);
      } catch (error) {
        if (error.response && error.response.status === 422) {
          const errores = Object.values(error.response.data.errors).flat().join(' / ');
          this.mostrarMensaje('❌ ' + errores, 'error');
        } else {
          this.mostrarMensaje('❌ Ocurrió un error inesperado 😬', 'error');
        }
      }
    },
    editarAlumno(alumno) {
      this.alumnoEditar = { ...alumno };
      window.scrollTo({ top: 0, behavior: 'smooth' });
    },
    async eliminarAlumno(alumno) {
      if (!confirm(`¿Eliminar a ${alumno.nombre_alumno}?`)) return;
      const { data } = await axios.delete(`/api/alumnos/${alumno.id}`);
      this.mostrarMensaje(data.message, 'exito');
      this.cargarAlumnos(this.filtrosActuales);
    },
    mostrarMensaje(texto, tipo) {
      this.mensaje = { texto, tipo };
      setTimeout(() => {
        if (this.mensaje.texto === texto) this.mensaje.texto = '';
      }, 4000);
    },
  },
};
</script>
