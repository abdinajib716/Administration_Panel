<template>
  <LoadingView :loading="loading">
    <Head :title="__('Settings')" />

    <Heading class="mb-6">{{ __('Settings') }}</Heading>

    <form autocomplete="off" @submit.prevent="save">
      <div class="tab-group">
        <div class="tab-card">
          <TabGroup>
            <TabList
              :aria-label="__('Settings')"
              class="tab-menu divide-x dark:divide-gray-700 border-l-gray-200 border-r-gray-200 border-t-gray-200 border-b-gray-200 dark:border-l-gray-700 dark:border-r-gray-700 dark:border-t-gray-700 dark:border-b-gray-700"
            >
              <Tab as="template" v-slot="{ selected }">
                <button
                  :class="tabClasses(selected)"
                  class="tab-item"
                  dusk="general-settings-tab-trigger"
                  type="button"
                >
                  <span class="capitalize">{{ __('General Settings') }}</span>
                </button>
              </Tab>

              <Tab as="template" v-slot="{ selected }">
                <button
                  :class="tabClasses(selected)"
                  class="tab-item"
                  dusk="email-configuration-tab-trigger"
                  type="button"
                >
                  <span class="capitalize">{{ __('Email Configuration') }}</span>
                </button>
              </Tab>
            </TabList>

            <TabPanels>
              <TabPanel
                class="general-settings tab fields-tab"
                dusk="general-settings-tab-content"
                :unmount="false"
              >
                <div class="mb-4">
                  <Heading :level="2">{{ __('General Settings') }}</Heading>
                  <p class="text-gray-500 text-sm font-semibold mt-2">
                    {{ __('Branding assets used across the system.') }}
                  </p>
                </div>

                <Card class="divide-y divide-gray-100 dark:divide-gray-700">
                  <DefaultField
                    :field="fieldFor('site_name', 'Site Name')"
                    :show-errors="false"
                  >
                    <template #field>
                      <input
                        id="site_name"
                        v-model="form.site_name"
                        type="text"
                        class="w-full form-control form-input form-control-bordered"
                        dusk="site_name"
                      />
                    </template>
                  </DefaultField>

                  <ImageSetting
                    :label="__('Site Logo Full (Lite Version)')"
                    setting-key="site_logo_light"
                    :value="form.site_logo_light"
                    @uploaded="setImage"
                    @removed="removeImage"
                  />

                  <ImageSetting
                    :label="__('Site Icon')"
                    setting-key="site_icon"
                    :value="form.site_icon"
                    @uploaded="setImage"
                    @removed="removeImage"
                  />

                  <ImageSetting
                    :label="__('Site Logo Full (Dark Version)')"
                    setting-key="site_logo_dark"
                    :value="form.site_logo_dark"
                    @uploaded="setImage"
                    @removed="removeImage"
                  />

                  <ImageSetting
                    :label="__('Site Favicon')"
                    setting-key="site_favicon"
                    :value="form.site_favicon"
                    @uploaded="setImage"
                    @removed="removeImage"
                  />

                  <ImageSetting
                    :label="__('Login Page Logo')"
                    setting-key="login_page_logo"
                    :value="form.login_page_logo"
                    @uploaded="setImage"
                    @removed="removeImage"
                  />
                </Card>

                <div class="flex justify-end mt-6">
                  <Button
                    :label="__('Save changes')"
                    :loading="saving"
                    :disabled="saving"
                    @click="save"
                  />
                </div>
              </TabPanel>

              <TabPanel
                class="email-configuration tab fields-tab"
                dusk="email-configuration-tab-content"
                :unmount="false"
              >
                <div class="mb-4">
                  <Heading :level="2">{{ __('Email Configuration') }}</Heading>
                  <p class="text-gray-500 text-sm font-semibold mt-2">
                    {{ __('SMTP and sender details used by the application.') }}
                  </p>
                </div>

                <Card class="divide-y divide-gray-100 dark:divide-gray-700">
                  <DefaultField
                    v-for="field in emailFields"
                    :key="field.attribute"
                    :field="fieldFor(field.attribute, field.name)"
                    :show-errors="false"
                  >
                    <template #field>
                      <input
                        :id="field.attribute"
                        v-model="form[field.attribute]"
                        :type="field.type"
                        :placeholder="field.placeholder"
                        class="w-full form-control form-input form-control-bordered"
                        :dusk="field.attribute"
                      />
                    </template>
                  </DefaultField>
                </Card>

                <div class="flex justify-end mt-6">
                  <Button
                    :label="__('Save changes')"
                    :loading="saving"
                    :disabled="saving"
                    @click="save"
                  />
                </div>
              </TabPanel>
            </TabPanels>
          </TabGroup>
        </div>
      </div>
    </form>
  </LoadingView>
</template>

<script>
import { TabGroup, TabList, Tab, TabPanels, TabPanel } from '@headlessui/vue'
import { Button } from 'laravel-nova-ui'
import ImageSetting from '../components/ImageSetting'

const imageKeys = [
  'site_icon',
  'site_favicon',
  'site_logo_light',
  'site_logo_dark',
  'login_page_logo',
]

export default {
  components: {
    Button,
    ImageSetting,
    Tab,
    TabGroup,
    TabList,
    TabPanel,
    TabPanels,
  },

  data() {
    return {
      loading: true,
      saving: false,
      form: {},
      emailFields: [
        { attribute: 'mail_mailer', name: 'Mail Mailer', type: 'text', placeholder: 'smtp' },
        { attribute: 'mail_host', name: 'Mail Host', type: 'text', placeholder: 'smtp.mail.com' },
        { attribute: 'mail_port', name: 'Mail Port', type: 'text', placeholder: '587' },
        { attribute: 'mail_username', name: 'Mail Username', type: 'text', placeholder: '' },
        { attribute: 'mail_password', name: 'Mail Password', type: 'password', placeholder: '' },
        { attribute: 'mail_encryption', name: 'Mail Encryption', type: 'text', placeholder: 'tls' },
        { attribute: 'mail_from_address', name: 'Mail From Address', type: 'email', placeholder: '' },
        { attribute: 'mail_from_name', name: 'Mail From Name', type: 'text', placeholder: '' },
      ],
    }
  },

  mounted() {
    this.load()
  },

  methods: {
    async load() {
      const { data } = await Nova.request().get('/nova-vendor/settings/settings')
      const settings = { ...data.general, ...data.email }

      this.form = Object.fromEntries(
        Object.entries(settings).map(([key, setting]) => [key, setting.value || ''])
      )

      this.loading = false
    },

    tabClasses(selected) {
      return selected
        ? 'active text-primary-500 font-bold border-b-2 !border-b-primary-500'
        : 'text-gray-600 hover:text-gray-800 dark:text-gray-400 hover:dark:text-gray-200'
    },

    fieldFor(attribute, name) {
      return {
        attribute,
        name: this.__(name),
        uniqueKey: attribute,
        visible: true,
        withLabel: true,
        inline: false,
        stacked: false,
        compact: false,
        fullWidth: false,
        required: false,
        helpText: null,
      }
    },

    setImage(key, value) {
      this.form[key] = value
    },

    removeImage(key) {
      this.form[key] = ''
    },

    async save() {
      this.saving = true

      try {
        const settings = Object.fromEntries(
          Object.entries(this.form).filter(([key]) => !imageKeys.includes(key))
        )

        await Nova.request().put('/nova-vendor/settings/settings', { settings })
        Nova.success(this.__('Settings saved.'))
      } catch (error) {
        Nova.error(this.__('The settings could not be saved.'))
        throw error
      } finally {
        this.saving = false
      }
    },
  },
}
</script>
