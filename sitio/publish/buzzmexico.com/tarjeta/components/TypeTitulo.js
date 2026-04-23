export default {
    props: ['mosaico'],
    template: /* html */`
        <div class="row ps-3">
            <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">{{mosaico.text.TitleGadget.GadgetTitle}}
                ${/* <span class="iconify titleinfo" data-icon="akar-icons:question" style="color: gray;"></span> */""}
            </label>
            <div class="col-sm-6 col-xl-7 my-md-2">
                <input v-model="mosaico.TITULO" id="mosaico_titulo" type="text" class="form-control">
            </div>
        </div>
    `,
}


