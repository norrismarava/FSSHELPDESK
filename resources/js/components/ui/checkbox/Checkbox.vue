<script setup>
import { computed } from "vue";
import { CheckboxRoot, CheckboxIndicator } from "radix-vue";
import { Check } from "lucide-vue-next";
import { cn } from "@/lib/utils";

const props = defineProps({
 checked: { type: [Boolean, String], required: false },
 defaultChecked: { type: Boolean, required: false },
 required: { type: Boolean, required: false },
 disabled: { type: Boolean, required: false },
 name: { type: String, required: false },
 value: { type: String, required: false },
 id: { type: String, required: false },
 class: { type: null, required: false },
});

const emits = defineEmits(["update:checked"]);

const forwarded = computed(() => {
 const { class: _, ...delegated } = props;
 return delegated;
});
</script>

<template>
 <CheckboxRoot v-bind="forwarded" :class="cn(
  'peer h-4 w-4 shrink-0 rounded-sm border border-primary ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 data-[state=checked]:bg-primary data-[state=checked]:text-primary-foreground',
  props.class
 )
  " @update:checked="emits('update:checked', $event)">
  <CheckboxIndicator class="flex items-center justify-center text-current">
   <Check class="h-4 w-4" />
  </CheckboxIndicator>
 </CheckboxRoot>
</template>
