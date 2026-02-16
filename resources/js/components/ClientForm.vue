<script setup>
import { ref, watch } from 'vue'
import axios from 'axios'

import { Input } from '@/components/ui/input'
import { Button } from '@/components/ui/button'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select'
import { Label } from '@/components/ui/label'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'

const form = ref({
  company_name: '',
  product: '',
  accounting_system: '',
  accounting_system_other: '',
  contact_name: '',
  phone: '',
  email: ''
})

const errors = ref({})
const submitting = ref(false)
const showAccountingSystem = ref(false)
const showAccountingOther = ref(false)

watch(() => form.value.product, (value) => {
  showAccountingSystem.value = value === 'virtual_fiscalisation'
  if (!showAccountingSystem.value) {
    form.value.accounting_system = ''
    form.value.accounting_system_other = ''
    showAccountingOther.value = false
  }
})

const validate = () => {
  const e = {}
  if (!form.value.company_name) e.company_name = 'Company name is required'
  if (!form.value.product) e.product = 'Product selection is required'
  if (showAccountingSystem.value && !form.value.accounting_system) e.accounting_system = 'Accounting system is required'
  if (showAccountingSystem.value && form.value.accounting_system === 'other' && !form.value.accounting_system_other) e.accounting_system_other = 'Please specify your accounting system'
  if (!form.value.contact_name) e.contact_name = 'Contact person is required'
  if (!form.value.phone) e.phone = 'Phone number is required'
  if (!form.value.email) e.email = 'Email is required'
  errors.value = e
  return Object.keys(e).length === 0
}

const submitForm = async () => {
  if (!validate()) return
  submitting.value = true
  errors.value = {}
  try {
    await axios.post('/promotions/submit', form.value)
    window.location.href = '/promotions'
  } catch (err) {
    const respErrors = err?.response?.data?.errors || {}
    errors.value = respErrors
    submitting.value = false
  }
}
</script>

<template>
  <div class="max-w-6xl mx-auto mt-12">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <Card class="md:col-span-2 border-green-200 shadow-lg">
        <CardHeader>
          <CardTitle class="text-green-700">Get Started</CardTitle>
        </CardHeader>

        <CardContent class="space-y-6">
          <div>
            <Label>Company Name</Label>
            <Input v-model="form.company_name" placeholder="e.g. Acme Pvt Ltd" class="placeholder:text-gray-400" />
            <div v-if="errors.company_name" class="text-red-600 text-sm mt-1">{{ errors.company_name }}</div>
          </div>

          <div>
            <Label>Product</Label>
            <Select v-model="form.product">
              <SelectTrigger :class="['w-full', !form.product ? 'text-gray-400' : 'text-gray-900']">
                <SelectValue placeholder="Select product" />
              </SelectTrigger>
              <SelectContent class="z-50 bg-white shadow-lg border rounded-md">
                <SelectItem value="pos_device">POS Device</SelectItem>
                <SelectItem value="virtual_fiscalisation">Virtual Fiscalisation</SelectItem>
                <SelectItem value="escan">eScan Antivirus</SelectItem>
              </SelectContent>
            </Select>
            <div v-if="errors.product" class="text-red-600 text-sm mt-1">{{ errors.product }}</div>
          </div>

          <div v-if="showAccountingSystem" class="space-y-4">
            <Label>Accounting System</Label>
            <Select v-model="form.accounting_system" @update:modelValue="val => showAccountingOther.value = (val === 'other')">
              <SelectTrigger :class="['w-full', !form.accounting_system ? 'text-gray-400' : 'text-gray-900']">
                <SelectValue placeholder="Select system" />
              </SelectTrigger>
              <SelectContent class="z-50 bg-white shadow-lg border rounded-md">
                <SelectItem value="quickbooks">QuickBooks</SelectItem>
                <SelectItem value="pastel">Pastel</SelectItem>
                <SelectItem value="xero">Xero</SelectItem>
                <SelectItem value="zoho">Zoho Books</SelectItem>
                <SelectItem value="sage">Sage</SelectItem>
                <SelectItem value="tally">Tally</SelectItem>
                <SelectItem value="wave">Wave</SelectItem>
                <SelectItem value="other">Other (specify)</SelectItem>
                <SelectItem value="none">I don’t have one</SelectItem>
              </SelectContent>
            </Select>
            <div v-if="errors.accounting_system" class="text-red-600 text-sm mt-1">{{ errors.accounting_system }}</div>

            <div v-if="showAccountingOther">
              <Label>Specify Accounting System</Label>
              <Input v-model="form.accounting_system_other" placeholder="Enter system name" class="placeholder:text-gray-400" />
              <div v-if="errors.accounting_system_other" class="text-red-600 text-sm mt-1">{{ errors.accounting_system_other }}</div>
            </div>
          </div>

          <div>
            <Label>Contact Person</Label>
            <Input v-model="form.contact_name" placeholder="e.g. Jane Doe" class="placeholder:text-gray-400" />
            <div v-if="errors.contact_name" class="text-red-600 text-sm mt-1">{{ errors.contact_name }}</div>
          </div>

          <div>
            <Label>Phone Number</Label>
            <Input type="tel" v-model="form.phone" placeholder="e.g. +263 77 123 4567" class="placeholder:text-gray-400" />
            <div v-if="errors.phone" class="text-red-600 text-sm mt-1">{{ errors.phone }}</div>
          </div>

          <div>
            <Label>Email</Label>
            <Input type="email" v-model="form.email" placeholder="you@example.com" class="placeholder:text-gray-400" />
            <div v-if="errors.email" class="text-red-600 text-sm mt-1">{{ errors.email }}</div>
          </div>

          <Button class="bg-green-600 hover:bg-green-700 w-full" :disabled="submitting" @click="submitForm">
            Submit
          </Button>
        </CardContent>
      </Card>

      <Card class="hidden md:block border-green-200 shadow-lg">
        <CardHeader>
          <CardTitle class="text-green-700">Your Selections</CardTitle>
        </CardHeader>
        <CardContent class="space-y-3">
          <div class="flex justify-between"><span class="text-gray-600">Product</span><span class="font-medium">{{ productLabel(form.product) }}</span></div>
          <div class="flex justify-between" v-if="showAccountingSystem"><span class="text-gray-600">Accounting</span><span class="font-medium">{{ accountingSystemLabel(form.accounting_system, form.accounting_system_other) }}</span></div>
          <div class="flex justify-between"><span class="text-gray-600">Contact</span><span class="font-medium">{{ form.contact_name || '—' }}</span></div>
          <div class="flex justify-between"><span class="text-gray-600">Phone</span><span class="font-medium">{{ form.phone || '—' }}</span></div>
          <div class="flex justify-between"><span class="text-gray-600">Email</span><span class="font-medium">{{ form.email || '—' }}</span></div>
        </CardContent>
      </Card>
    </div>
  </div>
</template>
const productLabel = (val) => {
  const map = {
    pos_device: 'POS Device',
    virtual_fiscalisation: 'Virtual Fiscalisation',
    escan: 'eScan Antivirus'
  }
  return map[val] || '—'
}

const accountingSystemLabel = (val, other) => {
  const map = {
    quickbooks: 'QuickBooks',
    pastel: 'Pastel',
    xero: 'Xero',
    zoho: 'Zoho Books',
    sage: 'Sage',
    tally: 'Tally',
    wave: 'Wave',
    other: other || 'Other',
    none: 'None'
  }
  return map[val] || '—'
}
