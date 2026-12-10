<template>
    <div class="constructor__step" id="finish">
        <div class="constructor__step-title">
            <p>ГОТОВО! ВАША ДВЕРЬ ОТ ДВЕРИ ENTER:</p>
        </div>
        <p v-if="loading" role="status">Готовим фотографии двери…</p>
        <p v-if="photoError" role="alert">{{ photoError }}</p>
        <button v-if="photoError" type="button" class="btn btn-white" @click="loadPhotos">Повторить</button>
        <div class="constructor__cards finish-card">
            <div v-for="(label, side) in doorSides" :key="side" class="constructor__card">
                <div class="constructor__card-image left__card p-5">
                    <img v-if="photos" :src="photos[side].url" :alt="label" class="finish-img">
                    <a v-if="photos" :href="photos[side].download_url" :aria-label="'Скачать фото — ' + label" class="download">
                        <img src="storage/img/download-ico.svg" class="download__ico" alt="">
                        <p>Сохранить фото на компьютер</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';
import { doorSides } from '../configuration';

export default {
    props: { confirmationId: { type: String, required: true } },
    emits: ['photos'],
    data() {
        return {
            doorSides,
            photos: null,
            loading: false,
            photoError: '',
            request: null,
        };
    },
    methods: {
        async loadPhotos() {
            const request = new AbortController();
            this.request = request;
            this.photoError = '';
            this.loading = true;
            try {
                const { data } = await axios.post('api/constructor/images', {
                    confirmation_id: this.confirmationId,
                }, { signal: request.signal });
                await Promise.all(Object.keys(doorSides).map(side => {
                    const image = new Image();
                    image.src = data.data[side].url;
                    return image.decode();
                }));
                if (request.signal.aborted) return;
                this.photos = data.data;
                this.$emit('photos', this.photos);
            } catch (error) {
                if (request.signal.aborted) return;
                this.photoError = error.response?.data?.errors?.confirmation_id?.[0]
                    ?? 'Не удалось подготовить изображения двери.';
            } finally {
                this.loading = false;
            }
        },
    },
    mounted() {
        this.loadPhotos();
    },
    beforeUnmount() {
        this.request?.abort();
    },
};
</script>

<style scoped>
.finish-img {
    width: 260px;
}

.download {
    position: absolute;
    bottom: 20px;
}

.download > img {
    position: relative;
}

@media (max-width: 1250px) {
    .finish-img {
        width: 240px;
        top: 20px;
    }
}

@media (max-width: 559.98px) {
    .finish-card .left__card {
        height: 300px;
    }

    .finish-img {
        width: 100px;
    }

    .download {
        max-width: 150px;
    }

    .download > a {
        display: flex;
        align-items: center;
        max-width: 160px;
    }

    .download > img {
        width: 25px;
        height: 25px;
    }

    .download > p {
        margin-left: 10px;
    }
}

@media (max-width: 399.98px) {
    .download {
        max-width: 130px;
    }

    .download > img {
        width: 20px;
        height: 20px;
    }

    .download > p {
        font-size: 11px;
    }
}

</style>
