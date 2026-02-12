import {defineField, defineType} from 'sanity'
import {SparklesIcon} from '@sanity/icons'

export default defineType({
  name: 'amenity',
  title: 'Amenity',
  type: 'document',
  icon: SparklesIcon,
  fields: [
    defineField({
      name: 'name',
      title: 'Name',
      type: 'string',
      validation: (Rule) => Rule.required(),
    }),
    defineField({
      name: 'icon',
      title: 'Icon Name',
      type: 'string',
      description: 'Lucide icon name (e.g., "wifi", "car", "pool", "gym")',
    }),
  ],
  preview: {
    select: {
      title: 'name',
      icon: 'icon',
    },
    prepare({title, icon}) {
      return {
        title,
        subtitle: icon ? `Icon: ${icon}` : 'No icon',
      }
    },
  },
})
