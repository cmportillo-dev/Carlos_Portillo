<template>
  <form class="form-alumno" @submit.prevent="enviar">
    <h2>{{ form.id ? '✏️ Editar alumno' : '➕ Nuevo alumno' }}</h2>

    <div class="campo">
      <label>Nombre completo *</label>
      <input v-model="form.nombre_alumno" type="text" placeholder="Ej: Ana Gómez" required />
    </div>

    <div class="campo">
      <label>Email *</label>
      <input v-model="form.email" type="email" placeholder="Ej: ana@correo.com" required />
    </div>

<CursoSelect
  ref="cursoSelectRef"
  :cursos="cursos"
  v-model="form.id_curso"
  :texto-inicial="textoCursoActual"
  @buscar="(texto) => $emit('buscar-curso', texto)"
/>

    <div class="acciones">
      <button type="submit" class="btn-guardar">
        {{ form.id ? '💾 Guardar cambios' : '➕ Registrar alumno' }}
      </button>
      <button v-if="form.id" type="button" class="btn-cancelar" @click="cancelar">
        Cancelar
      </button>
    </div>
  </form>
</template>

<script>
import CursoSelect from './CursoSelect.vue';

const vacio = () => ({ id: null, nombre_alumno: '', email: '', id_curso: '' });

export default {
  components: { CursoSelect },
  props: ['cursos', 'alumnoEditar'],
  emits: ['guardar', 'buscar-curso', 'cancelar'],
  data() {
    return { form: vacio() };
  },
  computed: {
    textoCursoActual() {
      if (this.alumnoEditar && this.alumnoEditar.curso) {
        return `${this.alumnoEditar.curso.nombre_curso} (${this.alumnoEditar.curso.turno})`;
      }
      return '';
    },
  },
  watch: {
    alumnoEditar(nuevo) {
      this.form = nuevo
        ? { id: nuevo.id, nombre_alumno: nuevo.nombre_alumno, email: nuevo.email, id_curso: nuevo.id_curso }
        : vacio();
    },
  },
methods: {
  enviar() {
    this.$emit('guardar', { ...this.form });
  },
  resetear() {
    this.form = vacio();
    this.$refs.cursoSelectRef?.limpiar();
  },
  cancelar() {
    this.resetear();
    this.$emit('cancelar');
  },
},
};
</script>
