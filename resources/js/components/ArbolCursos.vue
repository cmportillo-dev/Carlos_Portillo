<template>
  <ul class="arbol">
    <li v-for="curso in cursos" :key="curso.id" class="nodo-curso">
      <div class="encabezado-nodo" @click="toggle(curso.id)">
        <span class="flecha">{{ abiertos[curso.id] ? '▼' : '▶' }}</span>
        📁 {{ curso.nombre_curso }}
        <small>({{ curso.turno }} · {{ curso.alumnos.length }} alumno{{ curso.alumnos.length === 1 ? '' : 's' }})</small>
      </div>
      <ul v-show="abiertos[curso.id]" class="nodo-alumnos">
        <li v-for="alumno in curso.alumnos" :key="alumno.id">
          👤 {{ alumno.nombre_alumno }} — {{ alumno.email }}
        </li>
        <li v-if="!curso.alumnos.length" class="vacio">— sin alumnos —</li>
      </ul>
    </li>
    <li v-if="!cursos.length" class="vacio">Cargando árbol...</li>
  </ul>
</template>

<script>
export default {
  props: ['cursos'],
  data() {
    return { abiertos: {} };
  },
  methods: {
    toggle(id) {
      this.abiertos[id] = !this.abiertos[id];
    },
  },
};
</script>
