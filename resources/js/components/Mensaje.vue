<template>
  <transition name="fade">
    <div v-if="texto" :class="['mensaje', tipo]">
      <span>{{ texto }}</span>
      <button class="cerrar" @click="$emit('cerrar')">✖</button>
    </div>
  </transition>
</template>

<script>
export default {
  props: ['texto', 'tipo'],
  emits: ['cerrar'],
};
</script>
