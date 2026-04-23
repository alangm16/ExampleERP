export default {
    props: ['mosaico'],
    template: `
        <div class="row ps-3">
            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">{{mosaico.text.TextGadget.TextAuthor}}</label>
            <div class="col-sm-6 col-xl-7 my-md-2">
                <input v-model="mosaico.TITULO" id="mosaico_titulo" type="text" class="form-control">
            </div>
            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">{{mosaico.text.TextGadget.TextTitle}}</label>
            <div class="col-sm-6 col-xl-7 my-md-2">
                <textarea v-model="mosaico.TEXTO" cols="30" rows="4" class="form-control"></textarea>
            </div>
        </div>
    `,
}
