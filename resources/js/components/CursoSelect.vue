<template>
  <div class="campo select-buscable">
    <label>Curso *</label>
    <input
      type="text"
      v-model="texto"
      placeholder="Escribí para buscar un curso..."
      required
      @input="onInput"
      @focus="abierto = true"
      @blur="onBlur"
    />
    <ul v-if="abierto && cursos.length" class="opciones">
      <li v-for="curso in cursos" :key="curso.id" @mousedown.prevent="seleccionar(curso)">
        {{ curso.nombre_curso }} <small>({{ curso.turno }})</small>
      </li>
    </ul>
  </div>
</template>

<script>
export default {
  props: ['cursos', 'modelValue', 'textoInicial'],
  emits: ['update:modelValue', 'buscar'],
  data() {
    return {
      texto: this.textoInicial || '',
      abierto: false,
      timer: null,
    };
  },
  watch: {
    textoInicial(nuevo) {
      this.texto = nuevo || '';
    },
  },
methods: {
  onInput() {
    this.$emit('update:modelValue', '');
    clearTimeout(this.timer);
    this.timer = setTimeout(() => {
      this.$emit('buscar', this.texto);
    }, 300);
  },
  onBlur() {
    setTimeout(() => (this.abierto = false), 150);
  },
  seleccionar(curso) {
    this.texto = `${curso.nombre_curso} (${curso.turno})`;
    this.$emit('update:modelValue', curso.id);
    this.abierto = false;
  },
  limpiar() {
    this.texto = '';
    this.abierto = false;
  },
},
};
</script>
