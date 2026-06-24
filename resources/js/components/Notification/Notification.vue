<template>
<a class="d-flex justify-content-between" :id="notification.id"  :href="notification.action_url" v-on:click="markAsRead()">
<div class="media d-flex align-items-center">
        <div class="media-left pr-0">
            <div class="avatar mr-1 m-0"><img :src="iconnotifcation"  alt="avatar" height="39" width="39"></div>
        </div>
        <div class="media-body">
          <a href="#" class="notification-mark-read" title="Mark as read" @click.prevent="markAsRead">
          <i class="fa fa-times" aria-hidden="true" />
        </a>

        <strong class="notification-title">
          <a :href="notification.action_url">{{ notification.title }}</a>
        </strong>

        <p class="notification-desc">
          {{ notification.body }}
        </p>

        <div class="notification-meta">
          <small class="timestamp">
            <timeago :datetime="notification.created" :format="formatTime" :auto-update="30" />

          </small>
        </div>

        </div>
  </div>
</a>
</template>

<script>
export default {
  props: {
    notification: {
      type: Object,
      required: true
    }
  },
    data: () => ({
    url: APP_URL,
    iconnotifcation: imagedefultNotif,
  }),
 mounted () {
     this.getIconImage()
 },
  methods: {
    markAsRead () {
      this.$emit('read')
    },

      getIconImage () {
        const self=this;

         var icon=self.iconnotifcation;
          if (self.notification.icon) {


               var icon1=this.notification.icon;
                  if (icon1!='null' || icon1!=''|| icon1!=undefined) {
                        if (self.isUrlFound1(icon1)) {
                             self.iconnotifcation=icon1;
                           }
                  }




          }

        return  self.iconnotifcation;

    },
    isUrlFound1(url) {
  try {

    const response =fetch(url, {
      method: 'HEAD',
      cache: 'no-cache'
    });

    return response.status === 200;

  } catch(error) {
    // console.log(error);
    return false;
  }
},
    formatTime(time) {
  const d = new Date(time)
  return d.toLocaleString()
}


  }
}
</script>
