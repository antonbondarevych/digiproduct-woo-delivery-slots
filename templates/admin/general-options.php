<?php
/**
 * Tamplate for admin dashboard general options page
 * 
 */
?>
<div class="wrap">
        <form action="<?php htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'utf-8'); ?>?page=woo-delivery-slots-general-options" method="POST" class="wdws-geenral-options-form">
        <?php wp_nonce_field('save-general-options', 'save-general-options-nonce'); ?>
        <div class="bg-white rounded-lg shadow-lg">
            <div class="flex border-t p-4">
                <div class="w-4/6 text-left">
                    <h1 class="font-light leading-snug tracking-tight text-slate-600 mx-auto my-0 w-full text-2xl lg:max-w-3xl lg:text-5xl"><?= $h1; ?></h1>
                </div>
                <div class="w-2/6 text-right">
                    <button
                        type="sumbit"
                        name="dwds-save-general-options"
                        id="dwds-save-general-options"
                        class="text-white ml-auto bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800"
                    >Save options</button>
                </div>
            </div>
            <div class="flex max-w-8xl">
                <!-- Tabs List -->
                <div class="w-[10.0%] border-r">
                    <?php
                        $tabs_labels = $tabs['labels'];
                        $i = 1;
                        foreach ($tabs_labels as $k => $label) :  ?>
                            <button class="tab-button w-full flex items-center gap-2 px-4 py-3 text-left hover:bg-gray-100 focus:outline-none font-medium text-gray-700 border-l-4 border-transparent" data-tab="tab<?= $i++; ?>">
                                <?= esc_attr($label); ?>
                            </button>
                        <?php endforeach; ?>
                </div>

                <!-- Tabs Content -->
                <div class="w-3/4 p-6">
                    <?php
                        $tabs_labels = $tabs['labels'];
                        $i = 1;
                        foreach ($tabs_labels as $tab => $label) :  ?>
                                <div class="tab-content hidden" id="tab<?= $i++; ?>">
                                <h2 class="text-xl font-bold mb-2 pb-[20px]"><?= $label; ?></h2>

                                <?php
                                    $tab_content = $tabs['tab_' . $tab];
                                    if ( ! $tab_content ) continue;

                                    foreach ($tab_content as $number => $tab) : ?>

                                        <?php if ( $tab['type'] == 'text' ) : ?>
                                            <div class="flex items-center gap-4 mb-4 pb-[20px]">
                                                <div class="label-content">
                                                    <strong>
                                                        <label class="block mb-2 text-sm text-slate-600 min-w-[300px]" for="<?= $tab['name']; ?>">
                                                            <?= esc_attr(stripslashes($tab['title'])); ?>
                                                        </label>
                                                    </strong>
                                                    <p><?= esc_attr(stripslashes($tab['description'])); ?></p>
                                                </div>

                                                <input type="text" class="w-full bg-transparent placeholder:text-slate-400 text-slate-700 text-sm border border-slate-200 rounded pl-3 pr-8 py-2 transition duration-300 ease focus:outline-none focus:border-slate-400 hover:border-slate-400 shadow-sm focus:shadow-md appearance-none cursor-pointer max-w-[400px]" value="<?= esc_attr(stripslashes($tab['value'])); ?>" id="<?= esc_attr(stripslashes($tab['name'])); ?>" name="<?= esc_attr(stripslashes($tab['name'])); ?>" >
                                            </div>    
                                        <?php endif; ?>


                                        <?php if ( $tab['type'] == 'select' ) : ?>
                                            <div class="flex items-center gap-4 mb-4 pb-[20px]">
                                                <div class="label-content">
                                                    <strong>
                                                        <label class="block mb-2 text-sm text-slate-600 min-w-[300px]" for="<?= $tab['name']; ?>">
                                                            <?= esc_attr(stripslashes($tab['title'])); ?>
                                                        </label>
                                                    </strong>
                                                    <p><?= esc_attr(stripslashes($tab['description'])); ?></p>
                                                </div>
                                                <select name="<?= $tab['name']; ?>" id="<?= $tab['name']; ?>" class="w-full bg-transparent placeholder:text-slate-400 text-slate-700 text-sm border border-slate-200 rounded pl-3 pr-8 py-2 transition duration-300 ease focus:outline-none focus:border-slate-400 hover:border-slate-400 shadow-sm focus:shadow-md appearance-none cursor-pointer">
                                                    <?php foreach ($tab['options'] as $k => $option) : ?>
                                                        <?php 
                                                            $label = ( empty( $tab['labels'] ) ) ? ucfirst($option) : $tab['labels'][$k];
                                                            $selected = selected($tab['selected'], $option, false);
                                                        ?>
                                                        <option value="<?= esc_attr(stripslashes($option)); ?>" <?= $selected; ?>><?= esc_attr(stripslashes($label)); ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>    
                                        <?php endif; ?>

                                        <?php if ( $tab['type'] == 'number' ) : ?>
                                            <div class="flex items-center gap-4 mb-4 pb-[20px]">
                                                <div class="label-content">
                                                    <strong>
                                                        <label class="block mb-2 text-sm text-slate-600 min-w-[300px]" for="<?= $tab['name']; ?>">
                                                            <?= esc_attr(stripslashes($tab['title'])); ?>
                                                        </label>
                                                    </strong>
                                                    <p><?= esc_attr(stripslashes($tab['description'])); ?></p>
                                                </div>

                                                <input type="number" class="w-full bg-transparent placeholder:text-slate-400 text-slate-700 text-sm border border-slate-200 rounded pl-3 pr-8 py-2 transition duration-300 ease focus:outline-none focus:border-slate-400 hover:border-slate-400 shadow-sm focus:shadow-md appearance-none cursor-pointer max-w-[400px]" value="<?= esc_attr(stripslashes($tab['value'])); ?>" id="<?= esc_attr(stripslashes($tab['name'])); ?>" name="<?= esc_attr(stripslashes($tab['name'])); ?>" min="<?= $tab['min']; ?>" max="<?= $tab['max']; ?>" step="<?= $tab['step']; ?>">
                                            </div>    
                                        <?php endif; ?>

                                        <?php if ( $tab['type'] == 'checkbox' ) : ?>
                                            <div class="flex items-center gap-4 mb-4 pb-[20px]">
                                                <div class="label-content">
                                                    <strong>
                                                        <label class="block mb-2 text-sm text-slate-600 min-w-[300px]" for="<?= esc_attr(stripslashes($tab['name'])); ?>">
                                                            <?= esc_attr(stripslashes($tab['title'])); ?>
                                                        </label>
                                                    </strong>
                                                    <p><?= esc_attr(stripslashes($tab['description'])); ?></p>
                                                </div>
                                                <label class="flex items-center cursor-pointer relative">
                                                    <input type="checkbox" <?php checked($tab['value']); ?> class="peer h-5 w-5 cursor-pointer transition-all appearance-none rounded shadow hover:shadow-md border border-slate-300 checked:bg-blue-600 checked:border-blue-600" name="<?= esc_attr($tab['name']); ?>" id="<?= esc_attr(stripslashes($tab['name'])); ?>" value="1"/>
                                                
                                                    <span class="absolute text-white opacity-0 peer-checked:opacity-100 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" stroke="currentColor" stroke-width="1">
                                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                        </svg>
                                                    </span>
                                                </label>
             
                                            </div>    
                                        <?php endif; ?>

                                        <?php if ( $tab['type'] == 'section' ) : ?>
                                            <div class="flex items-center gap-4 mb-4 pb-[20px]">
                                                <h2><?= esc_attr(stripslashes($tab['title'])); ?></h2>
                                            </div>    
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>