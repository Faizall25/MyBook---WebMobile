package com.example.my_book.util

import android.content.Context
import android.net.Uri
import java.io.File
import java.io.FileOutputStream

fun uriToFile(context: Context, uri: Uri): File {
    val input = context.contentResolver.openInputStream(uri)!!
    val temp = File.createTempFile("tmp", ".jpg", context.cacheDir)

    FileOutputStream(temp).use { output ->
        input.copyTo(output)
    }

    return temp
}
