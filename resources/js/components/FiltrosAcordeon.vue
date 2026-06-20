<template>
  <div class="filtros-acordeon">
    <button type="button" class="acordeon-header" @click="abierto = !abierto">
      🔍 Filtros <span>{{ abierto ? '▲' : '▼' }}</span>
    </button>

    <div class="acordeon-contenido" :class="{ abierto }">
      <div class="grilla-filtros">
        <div class="campo">
          <label>Nombre</label>
          <input v-model="filtros.nombre" type="text" placeholder="Buscar por nombre..." @input="emitir" />
        </div>

        <div class="campo">
          <label>Curso</label>
          <select v-model="filtros.id_curso" @change="emitir" @focus="$emit('buscar-curso', '')">
            <option value="">Todos</option>
            <option v-for="curso in cursos" :key="curso.id" :value="curso.id">{{ curso.nombre_curso }}</option>
          </select>
        </div>

        <div class="campo">
          <label>Turno</label>
          <select v-model="filtros.turno" @change="emitir">
            <option value="">Todos</option>
            <option value="Mañana">Mañana</option>
            <option value="Tarde">Tarde</option>
            <option value="Noche">Noche</option>
          </select>
        </div>

        <div class="campo">
          <label>Inscripto desde</label>
          <input v-model="filtros.fecha_desde" type="date" @change="emitir" />
        </div>

        <div class="campo">
          <label>Inscripto hasta</label>
          <input v-model="filtros.fecha_hasta" type="date" @change="emitir" />
        </div>

        <button type="button" class="btn-limpiar" @click="limpiar">🧹 Limpiar filtros</button>
      </div>
    </div>
  </div>
</template>

<script>
const vacio = () => ({ nombre: '', id_curso: '', turno: '', fecha_desde: '', fecha_hasta: '' });

export default {
  props: ['cursos'],
  emits: ['filtrar', 'buscar-curso'],
  data() {
    return { abierto: true, filtros: vacio() };
  },
  methods: {
    emitir() {
      this.$emit('filtrar', { ...this.filtros });
    },
    limpiar() {
      this.filtros = vacio();
      this.emitir();
    },
  },
};
</script>
