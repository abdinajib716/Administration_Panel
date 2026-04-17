<template>
  <DefaultField :field="field" :show-errors="false">
    <template #field>
      <div class="space-y-4">
        <div v-if="value && files.length === 0" class="grid grid-cols-4 gap-x-6 gap-y-2">
          <div
            class="bg-gray-50 dark:bg-gray-700 relative aspect-square flex items-center justify-center border-2 border-gray-200 dark:border-gray-700 overflow-hidden rounded-lg"
          >
            <ImageLoader :src="value" :max-width="160" aspect="aspect-square" />
          </div>

          <div class="flex items-center">
            <Button
              variant="ghost"
              state="danger"
              :label="__('Remove')"
              :loading="uploading"
              :disabled="uploading"
              @click="remove"
            />
          </div>
        </div>

        <DropZone
          :files="files"
          accepted-types="image/*"
          input-dusk="image"
          :disabled="uploading"
          @file-changed="upload"
          @file-removed="clearFiles"
        />
      </div>
    </template>
  </DefaultField>
</template>

<script>
import { Button } from 'laravel-nova-ui'

export default {
  components: {
    Button,
  },

  props: {
    label: {
      type: String,
      required: true,
    },
    settingKey: {
      type: String,
      required: true,
    },
    value: {
      type: String,
      default: null,
    },
  },

  emits: ['uploaded', 'removed'],

  data() {
    return {
      uploading: false,
      files: [],
    }
  },

  computed: {
    field() {
      return {
        attribute: this.settingKey,
        name: this.label,
        uniqueKey: this.settingKey,
        visible: true,
        withLabel: true,
        inline: false,
        stacked: false,
        compact: false,
        fullWidth: true,
        required: false,
        helpText: null,
      }
    },
  },

  methods: {
    filePreview(file, processing = false) {
      return {
        name: file.name,
        extension: file.name.split('.').pop(),
        type: file.type,
        originalFile: file,
        processing,
        progress: processing ? 1 : 100,
      }
    },

    clearFiles() {
      this.files = []
    },

    async upload(files) {
      const file = files?.[0]

      if (!file) {
        return
      }

      this.uploading = true
      this.files = [this.filePreview(file, true)]

      const payload = new FormData()
      payload.append('image', file)

      try {
        const { data } = await Nova.request().post(
          `/nova-vendor/settings/settings/images/${this.settingKey}`,
          payload,
          { headers: { 'Content-Type': 'multipart/form-data' } }
        )

        this.$emit('uploaded', this.settingKey, data.value)
        Nova.success(this.__('Image uploaded.'))
        this.files = []
      } catch (error) {
        this.files = []
        Nova.error(this.__('The image could not be uploaded.'))
        throw error
      } finally {
        this.uploading = false
      }
    },

    async remove() {
      this.uploading = true

      try {
        await Nova.request().delete(
          `/nova-vendor/settings/settings/images/${this.settingKey}`
        )

        this.$emit('removed', this.settingKey)
        Nova.success(this.__('Image removed.'))
      } catch (error) {
        Nova.error(this.__('The image could not be removed.'))
        throw error
      } finally {
        this.uploading = false
      }
    },
  },
}
</script>
