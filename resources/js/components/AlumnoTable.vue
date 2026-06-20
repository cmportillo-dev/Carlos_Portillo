<template>
  <div class="tabla-wrap">
    <table class="tabla-alumnos">
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Email</th>
          <th>Curso</th>
          <th>Turno</th>
          <th>Inscripción</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="alumno in alumnos" :key="alumno.id">
          <td>{{ alumno.nombre_alumno }}</td>
          <td>{{ alumno.email }}</td>
          <td>{{ alumno.curso?.nombre_curso }}</td>
          <td>{{ alumno.curso?.turno }}</td>
          <td>{{ formatearFecha(alumno.created_at) }}</td>
          <td class="col-acciones">
            <button class="btn-icono" title="Editar" @click="$emit('editar', alumno)">✏️</button>
            <button class="btn-icono" title="Eliminar" @click="$emit('eliminar', alumno)">🗑️</button>
          </td>
        </tr>
        <tr v-if="!alumnos.length">
          <td colspan="6" class="vacio">😕 No se encontraron alumnos con esos filtros</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
export default {
  props: ['alumnos'],
  emits: ['editar', 'eliminar'],
  methods: {
    formatearFecha(fecha) {
      return new Date(fecha).toLocaleDateString('es-PY');
    },
  },
};
</script>
